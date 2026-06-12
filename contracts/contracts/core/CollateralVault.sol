// SPDX-License-Identifier: MIT
pragma solidity ^0.8.24;

import "@openzeppelin/contracts/utils/ReentrancyGuard.sol";
import "@openzeppelin/contracts/access/AccessControl.sol";
import "@openzeppelin/contracts/token/ERC20/IERC20.sol";
import "@openzeppelin/contracts/token/ERC20/utils/SafeERC20.sol";

contract CollateralVault is ReentrancyGuard, AccessControl {
    using SafeERC20 for IERC20;

    bytes32 public constant POOL_ROLE = keccak256("POOL_ROLE");
    mapping(address => mapping(address => uint256)) private balances;

    event CollateralDeposited(address indexed user, address indexed token, uint256 amount);
    event CollateralWithdrawn(address indexed user, address indexed token, uint256 amount);
    event CollateralTransferred(address indexed from, address indexed to, address indexed token, uint256 amount);

    error InsufficientBalance(uint256 requested, uint256 available);
    error InvalidAmount();

    constructor() { _grantRole(DEFAULT_ADMIN_ROLE, msg.sender); }

    function depositCollateral(address token, uint256 amount) external nonReentrant {
        if (amount == 0) revert InvalidAmount();
        IERC20(token).safeTransferFrom(msg.sender, address(this), amount);
        balances[msg.sender][token] += amount;
        emit CollateralDeposited(msg.sender, token, amount);
    }

    function withdrawCollateral(address token, uint256 amount) external nonReentrant {
        if (amount == 0) revert InvalidAmount();
        uint256 balance = balances[msg.sender][token];
        if (balance < amount) revert InsufficientBalance(amount, balance);
        balances[msg.sender][token] = balance - amount;
        IERC20(token).safeTransfer(msg.sender, amount);
        emit CollateralWithdrawn(msg.sender, token, amount);
    }

    function transferCollateral(address from, address to, address token, uint256 amount) external onlyRole(POOL_ROLE) nonReentrant {
        uint256 balance = balances[from][token];
        if (balance < amount) revert InsufficientBalance(amount, balance);
        balances[from][token] = balance - amount;
        IERC20(token).safeTransfer(to, amount);
        emit CollateralTransferred(from, to, token, amount);
    }

    function getCollateralBalance(address user, address token) external view returns (uint256) {
        return balances[user][token];
    }
}
