// SPDX-License-Identifier: MIT
pragma solidity ^0.8.24;

import "@openzeppelin/contracts/utils/ReentrancyGuard.sol";
import "@openzeppelin/contracts/utils/Pausable.sol";
import "@openzeppelin/contracts/access/AccessControl.sol";
import "@openzeppelin/contracts/token/ERC20/IERC20.sol";
import "@openzeppelin/contracts/token/ERC20/utils/SafeERC20.sol";
import "./CollateralVault.sol";
import "./InterestRateModel.sol";
import "../oracles/ChainlinkIntegration.sol";

contract LendingPool is ReentrancyGuard, Pausable, AccessControl {
    using SafeERC20 for IERC20;

    bytes32 public constant ADMIN_ROLE = keccak256("ADMIN_ROLE");
    bytes32 public constant LIQUIDATOR_ROLE = keccak256("LIQUIDATOR_ROLE");
    uint256 public constant BASIS_POINTS = 10_000;
    uint256 public constant PRECISION = 1e18;

    struct UserPosition {
        uint256 depositedAmount;
        uint256 borrowedAmount;
        uint256 lastInterestUpdate;
        uint256 accruedInterest;
        bool isActive;
    }

    struct PoolInfo {
        uint256 totalDeposits;
        uint256 totalBorrows;
        uint256 reserveFactor;
        uint256 liquidationThreshold;
        uint256 loanToValueRatio;
        bool isActive;
    }

    mapping(address => mapping(address => UserPosition)) public userPositions;
    mapping(address => PoolInfo) public pools;

    CollateralVault public immutable vault;
    InterestRateModel public immutable interestModel;
    ChainlinkIntegration public immutable oracle;

    event Deposited(address indexed user, address indexed asset, uint256 amount);
    event Borrowed(address indexed user, address indexed asset, uint256 amount, address collateralAsset);
    event Repaid(address indexed user, address indexed asset, uint256 amount);
    event Liquidated(address indexed borrower, address indexed liquidator, uint256 debtAmount, uint256 collateralSeized);
    event PoolCreated(address indexed asset, uint256 ltv, uint256 liquidationThreshold);

    error InsufficientCollateral(uint256 required, uint256 provided);
    error InsufficientLiquidity(uint256 requested, uint256 available);
    error PositionHealthy(uint256 healthFactor);
    error InvalidAmount();
    error PoolNotActive();

    constructor(address _vault, address _interestModel, address _oracle) {
        vault = CollateralVault(_vault);
        interestModel = InterestRateModel(_interestModel);
        oracle = ChainlinkIntegration(_oracle);
        _grantRole(DEFAULT_ADMIN_ROLE, msg.sender);
        _grantRole(ADMIN_ROLE, msg.sender);
        _grantRole(LIQUIDATOR_ROLE, msg.sender);
    }

    function deposit(address asset, uint256 amount) external nonReentrant whenNotPaused {
        if (amount == 0) revert InvalidAmount();
        if (!pools[asset].isActive) revert PoolNotActive();
        _accrueInterest(asset, msg.sender);
        IERC20(asset).safeTransferFrom(msg.sender, address(this), amount);
        userPositions[msg.sender][asset].depositedAmount += amount;
        userPositions[msg.sender][asset].isActive = true;
        pools[asset].totalDeposits += amount;
        emit Deposited(msg.sender, asset, amount);
    }

    function borrow(address borrowAsset, uint256 borrowAmount, address collateralAsset) external nonReentrant whenNotPaused {
        if (borrowAmount == 0) revert InvalidAmount();
        if (!pools[borrowAsset].isActive) revert PoolNotActive();
        _accrueInterest(borrowAsset, msg.sender);

        uint256 collateralValue = _getCollateralValue(msg.sender, collateralAsset);
        uint256 borrowValue = _getAssetValue(borrowAsset, borrowAmount);
        uint256 maxBorrow = (collateralValue * pools[borrowAsset].loanToValueRatio) / BASIS_POINTS;
        uint256 existingDebtValue = _getDebtValue(msg.sender, borrowAsset);
        if (existingDebtValue + borrowValue > maxBorrow) revert InsufficientCollateral(existingDebtValue + borrowValue, maxBorrow);

        uint256 availableLiquidity = pools[borrowAsset].totalDeposits - pools[borrowAsset].totalBorrows;
        if (borrowAmount > availableLiquidity) revert InsufficientLiquidity(borrowAmount, availableLiquidity);

        userPositions[msg.sender][borrowAsset].borrowedAmount += borrowAmount;
        userPositions[msg.sender][borrowAsset].lastInterestUpdate = block.timestamp;
        userPositions[msg.sender][borrowAsset].isActive = true;
        pools[borrowAsset].totalBorrows += borrowAmount;
        IERC20(borrowAsset).safeTransfer(msg.sender, borrowAmount);
        emit Borrowed(msg.sender, borrowAsset, borrowAmount, collateralAsset);
    }

    function repay(address asset, uint256 amount) external nonReentrant whenNotPaused {
        if (amount == 0) revert InvalidAmount();
        _accrueInterest(asset, msg.sender);
        UserPosition storage pos = userPositions[msg.sender][asset];
        uint256 totalDebt = pos.borrowedAmount + pos.accruedInterest;
        uint256 payment = amount > totalDebt ? totalDebt : amount;
        IERC20(asset).safeTransferFrom(msg.sender, address(this), payment);
        uint256 principalPaid;
        if (payment >= pos.accruedInterest) {
            principalPaid = payment - pos.accruedInterest;
            pos.accruedInterest = 0;
            pos.borrowedAmount -= principalPaid;
        } else {
            pos.accruedInterest -= payment;
        }
        pools[asset].totalBorrows -= principalPaid;
        emit Repaid(msg.sender, asset, payment);
    }

    function liquidate(address borrower, address debtAsset, address collateralAsset, uint256 debtAmount) external nonReentrant onlyRole(LIQUIDATOR_ROLE) {
        uint256 healthFactor = getHealthFactor(borrower, debtAsset, collateralAsset);
        if (healthFactor >= PRECISION) revert PositionHealthy(healthFactor);
        _accrueInterest(debtAsset, borrower);
        uint256 collateralToSeize = _calculateCollateralToSeize(debtAsset, debtAmount, collateralAsset);
        IERC20(debtAsset).safeTransferFrom(msg.sender, address(this), debtAmount);
        userPositions[borrower][debtAsset].borrowedAmount -= debtAmount;
        pools[debtAsset].totalBorrows -= debtAmount;
        vault.transferCollateral(borrower, msg.sender, collateralAsset, collateralToSeize);
        emit Liquidated(borrower, msg.sender, debtAmount, collateralToSeize);
    }

    function getHealthFactor(address user, address debtAsset, address collateralAsset) public view returns (uint256) {
        uint256 debtValue = _getDebtValue(user, debtAsset);
        if (debtValue == 0) return type(uint256).max;
        uint256 collateralValue = _getCollateralValue(user, collateralAsset);
        return (collateralValue * pools[debtAsset].liquidationThreshold * PRECISION) / (debtValue * BASIS_POINTS);
    }

    function getUtilizationRate(address asset) public view returns (uint256) {
        uint256 totalDeposits = pools[asset].totalDeposits;
        if (totalDeposits == 0) return 0;
        return (pools[asset].totalBorrows * PRECISION) / totalDeposits;
    }

    function createPool(address asset, uint256 ltvRatio, uint256 liquidationThreshold, uint256 reserveFactor) external onlyRole(ADMIN_ROLE) {
        pools[asset] = PoolInfo(0, 0, reserveFactor, liquidationThreshold, ltvRatio, true);
        emit PoolCreated(asset, ltvRatio, liquidationThreshold);
    }

    function pause() external onlyRole(ADMIN_ROLE) { _pause(); }
    function unpause() external onlyRole(ADMIN_ROLE) { _unpause(); }

    function _accrueInterest(address asset, address user) internal {
        UserPosition storage pos = userPositions[user][asset];
        if (pos.borrowedAmount == 0) {
            pos.lastInterestUpdate = block.timestamp;
            return;
        }
        uint256 timeElapsed = block.timestamp - pos.lastInterestUpdate;
        if (timeElapsed == 0) return;
        uint256 interestRate = interestModel.getBorrowRate(getUtilizationRate(asset));
        uint256 interest = (pos.borrowedAmount * interestRate * timeElapsed) / (PRECISION * 365 days);
        pos.accruedInterest += interest;
        pos.lastInterestUpdate = block.timestamp;
    }

    function _getAssetValue(address asset, uint256 amount) internal view returns (uint256) {
        return (amount * oracle.getPrice(asset)) / PRECISION;
    }

    function _getCollateralValue(address user, address collateralAsset) internal view returns (uint256) {
        return _getAssetValue(collateralAsset, vault.getCollateralBalance(user, collateralAsset));
    }

    function _getDebtValue(address user, address debtAsset) internal view returns (uint256) {
        UserPosition storage pos = userPositions[user][debtAsset];
        return _getAssetValue(debtAsset, pos.borrowedAmount + pos.accruedInterest);
    }

    function _calculateCollateralToSeize(address debtAsset, uint256 debtAmount, address collateralAsset) internal view returns (uint256) {
        uint256 debtValue = _getAssetValue(debtAsset, debtAmount);
        uint256 collateralPrice = oracle.getPrice(collateralAsset);
        uint256 liquidationBonus = 10_500;
        return (debtValue * liquidationBonus * PRECISION) / (collateralPrice * BASIS_POINTS);
    }
}
