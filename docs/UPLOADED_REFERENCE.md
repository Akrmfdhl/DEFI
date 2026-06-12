# DeFi Lending & Asset Management Platform
## Complete Architecture Reference

---

## 1. Laravel — Clean Architecture Folder Structure

```
defi-platform/
├── app/
│   ├── Console/
│   │   └── Commands/
│   │       ├── SyncBlockchainEvents.php      # Sinkronisasi event on-chain ke DB
│   │       ├── ProcessLiquidations.php       # Cek posisi undercollateralized
│   │       └── UpdatePriceFeeds.php          # Pull harga dari Chainlink oracle
│   │
│   ├── Domain/                               # ═══ CORE BUSINESS LOGIC ═══
│   │   ├── Lending/
│   │   │   ├── Entities/
│   │   │   │   ├── Loan.php                  # Entity pinjaman
│   │   │   │   ├── CollateralPosition.php    # Entity posisi jaminan
│   │   │   │   └── LendingPool.php           # Entity pool likuiditas
│   │   │   ├── ValueObjects/
│   │   │   │   ├── LoanAmount.php            # VO untuk amount pinjaman
│   │   │   │   ├── CollateralRatio.php       # VO untuk rasio jaminan
│   │   │   │   └── InterestRate.php          # VO untuk suku bunga
│   │   │   ├── Repositories/
│   │   │   │   ├── LoanRepositoryInterface.php
│   │   │   │   └── PoolRepositoryInterface.php
│   │   │   └── Events/
│   │   │       ├── LoanCreated.php
│   │   │       ├── LoanRepaid.php
│   │   │       └── CollateralLiquidated.php
│   │   │
│   │   ├── Asset/
│   │   │   ├── Entities/
│   │   │   │   ├── Asset.php                 # Entity aset crypto
│   │   │   │   └── AssetPrice.php            # Entity harga aset
│   │   │   ├── ValueObjects/
│   │   │   │   └── TokenAddress.php
│   │   │   └── Repositories/
│   │   │       └── AssetRepositoryInterface.php
│   │   │
│   │   ├── User/
│   │   │   ├── Entities/
│   │   │   │   ├── User.php
│   │   │   │   └── WalletProfile.php
│   │   │   ├── ValueObjects/
│   │   │   │   └── WalletAddress.php
│   │   │   └── Repositories/
│   │   │       └── UserRepositoryInterface.php
│   │   │
│   │   └── Blockchain/
│   │       ├── Entities/
│   │       │   └── Transaction.php
│   │       ├── ValueObjects/
│   │       │   ├── TxHash.php
│   │       │   └── BlockNumber.php
│   │       └── Repositories/
│   │           └── TransactionRepositoryInterface.php
│   │
│   ├── Application/                          # ═══ USE CASES / APP SERVICES ═══
│   │   ├── Lending/
│   │   │   ├── Commands/
│   │   │   │   ├── CreateLoanCommand.php
│   │   │   │   ├── RepayLoanCommand.php
│   │   │   │   └── LiquidatePositionCommand.php
│   │   │   ├── Handlers/
│   │   │   │   ├── CreateLoanHandler.php
│   │   │   │   ├── RepayLoanHandler.php
│   │   │   │   └── LiquidatePositionHandler.php
│   │   │   └── Queries/
│   │   │       ├── GetUserLoansQuery.php
│   │   │       └── GetPoolStatsQuery.php
│   │   │
│   │   ├── Asset/
│   │   │   ├── Commands/
│   │   │   │   └── DepositCollateralCommand.php
│   │   │   └── Queries/
│   │   │       └── GetAssetPriceQuery.php
│   │   │
│   │   └── Blockchain/
│   │       ├── Commands/
│   │       │   └── BroadcastTransactionCommand.php
│   │       └── Queries/
│   │           └── GetTransactionStatusQuery.php
│   │
│   ├── Infrastructure/                       # ═══ IMPLEMENTASI TEKNIS ═══
│   │   ├── Persistence/
│   │   │   ├── Eloquent/
│   │   │   │   ├── Models/
│   │   │   │   │   ├── LoanModel.php
│   │   │   │   │   ├── AssetModel.php
│   │   │   │   │   ├── UserModel.php
│   │   │   │   │   └── TransactionModel.php
│   │   │   │   └── Repositories/
│   │   │   │       ├── EloquentLoanRepository.php
│   │   │   │       ├── EloquentAssetRepository.php
│   │   │   │       └── EloquentUserRepository.php
│   │   │   └── Cache/
│   │   │       ├── RedisPriceFeedCache.php
│   │   │       └── RedisPoolStatsCache.php
│   │   │
│   │   ├── Blockchain/
│   │   │   ├── Web3/
│   │   │   │   ├── Web3Client.php            # Wrapper web3.php
│   │   │   │   ├── ContractInteractor.php    # ABI caller
│   │   │   │   └── EventListener.php         # Listen contract events
│   │   │   ├── Contracts/
│   │   │   │   ├── LendingPoolContract.php   # Interaksi LendingPool.sol
│   │   │   │   ├── CollateralVault.php       # Interaksi Vault.sol
│   │   │   │   └── OracleContract.php        # Chainlink price feed
│   │   │   └── Signing/
│   │   │       └── TransactionSigner.php     # Sign tx via HSM/KMS
│   │   │
│   │   ├── ExternalServices/
│   │   │   ├── Chainlink/
│   │   │   │   └── ChainlinkPriceFeed.php
│   │   │   ├── Notification/
│   │   │   │   ├── FirebaseNotification.php
│   │   │   │   └── TelegramAlertService.php
│   │   │   └── Fiat/
│   │   │       └── MidtransGateway.php       # Integrasi pembayaran IDR
│   │   │
│   │   └── Security/
│   │       ├── HsmKeyManager.php             # Hardware Security Module
│   │       ├── ZkProofVerifier.php           # Zero-knowledge proof
│   │       └── AuditLogger.php               # Log immutable ke blockchain
│   │
│   ├── Interfaces/                           # ═══ DELIVERY LAYER ═══
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── Api/
│   │   │   │   │   ├── V1/
│   │   │   │   │   │   ├── LoanController.php
│   │   │   │   │   │   ├── AssetController.php
│   │   │   │   │   │   ├── PoolController.php
│   │   │   │   │   │   └── AuthController.php
│   │   │   │   │   └── V2/               # Backward-compatible upgrade
│   │   │   │   └── Admin/
│   │   │   │       ├── DashboardController.php
│   │   │   │       ├── LiquidationController.php
│   │   │   │       └── ReportController.php
│   │   │   ├── Requests/
│   │   │   │   ├── CreateLoanRequest.php
│   │   │   │   └── DepositCollateralRequest.php
│   │   │   ├── Resources/
│   │   │   │   ├── LoanResource.php
│   │   │   │   └── PoolResource.php
│   │   │   └── Middleware/
│   │   │       ├── WalletSignatureVerify.php # Verif signature MetaMask
│   │   │       ├── RateLimitBlockchain.php
│   │   │       └── ApiVersioning.php
│   │   │
│   │   └── Jobs/
│   │       ├── SyncLoanEventsJob.php
│   │       ├── LiquidationCheckJob.php
│   │       └── PriceFeedUpdateJob.php
│   │
│   └── Providers/
│       ├── AppServiceProvider.php
│       ├── BlockchainServiceProvider.php     # Bind Web3 contracts
│       ├── RepositoryServiceProvider.php     # Bind interfaces ke impl
│       └── DomainEventServiceProvider.php
│
├── contracts/                                # ═══ SOLIDITY SMART CONTRACTS ═══
│   ├── core/
│   │   ├── LendingPool.sol
│   │   ├── CollateralVault.sol
│   │   └── InterestRateModel.sol
│   ├── tokens/
│   │   ├── DeFiToken.sol                     # ERC-20 platform token
│   │   └── DebtToken.sol                     # Representasi utang
│   ├── governance/
│   │   ├── MultiSigGovernance.sol
│   │   └── TimelockController.sol
│   ├── oracles/
│   │   └── ChainlinkIntegration.sol
│   └── security/
│       ├── ReentrancyGuard.sol
│       └── Pausable.sol
│
├── tests/
│   ├── Unit/
│   │   ├── Domain/
│   │   └── Application/
│   ├── Feature/
│   │   ├── LendingTest.php
│   │   └── BlockchainSyncTest.php
│   └── Contract/                             # Foundry / Hardhat tests
│       ├── LendingPool.t.sol
│       └── CollateralVault.t.sol
│
├── database/
│   ├── migrations/
│   │   ├── create_loans_table.php
│   │   ├── create_collateral_positions_table.php
│   │   ├── create_assets_table.php
│   │   ├── create_transactions_table.php
│   │   └── create_price_feeds_table.php
│   └── seeders/
│       └── AssetSeeder.php
│
├── config/
│   ├── blockchain.php                        # RPC endpoints, chain IDs
│   ├── contracts.php                         # Contract addresses per network
│   └── defi.php                              # LTV ratios, liquidation threshold
│
└── routes/
    ├── api.php                               # REST API routes
    ├── admin.php                             # Admin panel routes
    └── webhooks.php                          # Blockchain webhook receivers
```

---

## 2. Smart Contract Solidity — Core Contracts

### LendingPool.sol
```solidity
// SPDX-License-Identifier: MIT
pragma solidity ^0.8.20;

import "@openzeppelin/contracts/security/ReentrancyGuard.sol";
import "@openzeppelin/contracts/security/Pausable.sol";
import "@openzeppelin/contracts/access/AccessControl.sol";
import "@openzeppelin/contracts/token/ERC20/IERC20.sol";
import "./CollateralVault.sol";
import "./InterestRateModel.sol";
import "../oracles/ChainlinkIntegration.sol";

/**
 * @title LendingPool
 * @notice Core smart contract untuk DeFi lending platform
 * @dev Handles deposit, borrow, repay, dan liquidation
 */
contract LendingPool is ReentrancyGuard, Pausable, AccessControl {

    bytes32 public constant ADMIN_ROLE = keccak256("ADMIN_ROLE");
    bytes32 public constant LIQUIDATOR_ROLE = keccak256("LIQUIDATOR_ROLE");

    // ═══ STRUCTS ═══

    struct UserPosition {
        uint256 depositedAmount;      // Total aset yang didepositkan
        uint256 borrowedAmount;       // Total yang dipinjam
        uint256 lastInterestUpdate;   // Timestamp update bunga terakhir
        uint256 accruedInterest;      // Bunga yang sudah terakumulasi
        bool isActive;
    }

    struct PoolInfo {
        uint256 totalDeposits;        // Total deposit semua user
        uint256 totalBorrows;         // Total pinjaman aktif
        uint256 reserveFactor;        // % untuk reserve protokol (basis points)
        uint256 liquidationThreshold; // LTV maksimum sebelum likuidasi (basis points)
        uint256 loanToValueRatio;     // LTV maksimum untuk borrow (basis points)
        bool isActive;
    }

    // ═══ STATE VARIABLES ═══

    mapping(address => mapping(address => UserPosition)) public userPositions;
    // user => asset => position

    mapping(address => PoolInfo) public pools;
    // asset address => pool info

    CollateralVault public immutable vault;
    InterestRateModel public immutable interestModel;
    ChainlinkIntegration public immutable oracle;

    uint256 public constant BASIS_POINTS = 10_000;
    uint256 public constant PRECISION = 1e18;

    // ═══ EVENTS ═══

    event Deposited(address indexed user, address indexed asset, uint256 amount);
    event Borrowed(address indexed user, address indexed asset, uint256 amount, address collateralAsset);
    event Repaid(address indexed user, address indexed asset, uint256 amount);
    event Liquidated(address indexed borrower, address indexed liquidator, uint256 debtAmount, uint256 collateralSeized);
    event PoolCreated(address indexed asset, uint256 ltv, uint256 liquidationThreshold);

    // ═══ ERRORS ═══

    error InsufficientCollateral(uint256 required, uint256 provided);
    error InsufficientLiquidity(uint256 requested, uint256 available);
    error PositionHealthy(uint256 healthFactor);
    error InvalidAmount();
    error PoolNotActive();

    // ═══ CONSTRUCTOR ═══

    constructor(
        address _vault,
        address _interestModel,
        address _oracle
    ) {
        vault = CollateralVault(_vault);
        interestModel = InterestRateModel(_interestModel);
        oracle = ChainlinkIntegration(_oracle);
        _grantRole(DEFAULT_ADMIN_ROLE, msg.sender);
        _grantRole(ADMIN_ROLE, msg.sender);
    }

    // ═══ CORE FUNCTIONS ═══

    /**
     * @notice Deposit aset sebagai likuiditas ke pool
     * @param asset Address token ERC-20 yang didepositkan
     * @param amount Jumlah yang didepositkan (dalam wei)
     */
    function deposit(address asset, uint256 amount)
        external
        nonReentrant
        whenNotPaused
    {
        if (amount == 0) revert InvalidAmount();
        if (!pools[asset].isActive) revert PoolNotActive();

        _accrueInterest(asset, msg.sender);

        IERC20(asset).transferFrom(msg.sender, address(this), amount);
        userPositions[msg.sender][asset].depositedAmount += amount;
        pools[asset].totalDeposits += amount;

        emit Deposited(msg.sender, asset, amount);
    }

    /**
     * @notice Pinjam aset menggunakan collateral
     * @param borrowAsset Token yang ingin dipinjam
     * @param borrowAmount Jumlah yang ingin dipinjam
     * @param collateralAsset Token yang dijadikan jaminan
     */
    function borrow(
        address borrowAsset,
        uint256 borrowAmount,
        address collateralAsset
    )
        external
        nonReentrant
        whenNotPaused
    {
        if (borrowAmount == 0) revert InvalidAmount();
        if (!pools[borrowAsset].isActive) revert PoolNotActive();

        _accrueInterest(borrowAsset, msg.sender);

        uint256 collateralValue = _getCollateralValue(msg.sender, collateralAsset);
        uint256 borrowValue = _getAssetValue(borrowAsset, borrowAmount);
        uint256 maxBorrow = (collateralValue * pools[borrowAsset].loanToValueRatio) / BASIS_POINTS;

        uint256 existingDebt = userPositions[msg.sender][borrowAsset].borrowedAmount;
        if (existingDebt + borrowValue > maxBorrow) {
            revert InsufficientCollateral(existingDebt + borrowValue, maxBorrow);
        }

        uint256 availableLiquidity = pools[borrowAsset].totalDeposits - pools[borrowAsset].totalBorrows;
        if (borrowAmount > availableLiquidity) {
            revert InsufficientLiquidity(borrowAmount, availableLiquidity);
        }

        userPositions[msg.sender][borrowAsset].borrowedAmount += borrowAmount;
        pools[borrowAsset].totalBorrows += borrowAmount;

        IERC20(borrowAsset).transfer(msg.sender, borrowAmount);

        emit Borrowed(msg.sender, borrowAsset, borrowAmount, collateralAsset);
    }

    /**
     * @notice Bayar kembali pinjaman
     */
    function repay(address asset, uint256 amount)
        external
        nonReentrant
        whenNotPaused
    {
        if (amount == 0) revert InvalidAmount();

        _accrueInterest(asset, msg.sender);

        UserPosition storage pos = userPositions[msg.sender][asset];
        uint256 totalDebt = pos.borrowedAmount + pos.accruedInterest;
        uint256 repayAmount = amount > totalDebt ? totalDebt : amount;

        IERC20(asset).transferFrom(msg.sender, address(this), repayAmount);

        if (repayAmount >= pos.accruedInterest) {
            repayAmount -= pos.accruedInterest;
            pos.accruedInterest = 0;
            pos.borrowedAmount -= repayAmount;
        } else {
            pos.accruedInterest -= repayAmount;
        }

        pools[asset].totalBorrows -= repayAmount;

        emit Repaid(msg.sender, asset, repayAmount);
    }

    /**
     * @notice Likuidasi posisi undercollateralized
     * @dev Hanya bisa dipanggil jika health factor < 1
     */
    function liquidate(
        address borrower,
        address debtAsset,
        address collateralAsset,
        uint256 debtAmount
    )
        external
        nonReentrant
        onlyRole(LIQUIDATOR_ROLE)
    {
        uint256 healthFactor = getHealthFactor(borrower, debtAsset, collateralAsset);
        if (healthFactor >= PRECISION) {
            revert PositionHealthy(healthFactor);
        }

        _accrueInterest(debtAsset, borrower);

        uint256 collateralToSeize = _calculateCollateralToSeize(
            debtAsset, debtAmount, collateralAsset
        );

        IERC20(debtAsset).transferFrom(msg.sender, address(this), debtAmount);
        userPositions[borrower][debtAsset].borrowedAmount -= debtAmount;
        pools[debtAsset].totalBorrows -= debtAmount;

        vault.transferCollateral(borrower, msg.sender, collateralAsset, collateralToSeize);

        emit Liquidated(borrower, msg.sender, debtAmount, collateralToSeize);
    }

    // ═══ VIEW FUNCTIONS ═══

    /**
     * @notice Hitung health factor posisi user
     * @return Health factor dalam PRECISION (1e18 = 1.0, di bawah itu = liquidatable)
     */
    function getHealthFactor(
        address user,
        address debtAsset,
        address collateralAsset
    ) public view returns (uint256) {
        uint256 collateralValue = _getCollateralValue(user, collateralAsset);
        uint256 debtValue = _getDebtValue(user, debtAsset);

        if (debtValue == 0) return type(uint256).max;

        uint256 liquidationThreshold = pools[debtAsset].liquidationThreshold;
        return (collateralValue * liquidationThreshold * PRECISION) / (debtValue * BASIS_POINTS);
    }

    function getUtilizationRate(address asset) public view returns (uint256) {
        uint256 totalDeposits = pools[asset].totalDeposits;
        if (totalDeposits == 0) return 0;
        return (pools[asset].totalBorrows * PRECISION) / totalDeposits;
    }

    // ═══ INTERNAL FUNCTIONS ═══

    function _accrueInterest(address asset, address user) internal {
        UserPosition storage pos = userPositions[user][asset];
        if (pos.borrowedAmount == 0) return;

        uint256 timeElapsed = block.timestamp - pos.lastInterestUpdate;
        if (timeElapsed == 0) return;

        uint256 utilizationRate = getUtilizationRate(asset);
        uint256 interestRate = interestModel.getBorrowRate(utilizationRate);

        uint256 interest = (pos.borrowedAmount * interestRate * timeElapsed) / (PRECISION * 365 days);
        pos.accruedInterest += interest;
        pos.lastInterestUpdate = block.timestamp;
    }

    function _getAssetValue(address asset, uint256 amount) internal view returns (uint256) {
        uint256 price = oracle.getPrice(asset);
        return (amount * price) / PRECISION;
    }

    function _getCollateralValue(address user, address collateralAsset) internal view returns (uint256) {
        uint256 collateralAmount = vault.getCollateralBalance(user, collateralAsset);
        return _getAssetValue(collateralAsset, collateralAmount);
    }

    function _getDebtValue(address user, address debtAsset) internal view returns (uint256) {
        UserPosition storage pos = userPositions[user][debtAsset];
        return _getAssetValue(debtAsset, pos.borrowedAmount + pos.accruedInterest);
    }

    function _calculateCollateralToSeize(
        address debtAsset,
        uint256 debtAmount,
        address collateralAsset
    ) internal view returns (uint256) {
        uint256 debtValue = _getAssetValue(debtAsset, debtAmount);
        uint256 collateralPrice = oracle.getPrice(collateralAsset);
        uint256 liquidationBonus = 10_500; // 5% bonus untuk liquidator
        return (debtValue * liquidationBonus) / (collateralPrice * BASIS_POINTS / PRECISION);
    }

    // ═══ ADMIN FUNCTIONS ═══

    function createPool(
        address asset,
        uint256 ltvRatio,
        uint256 liquidationThreshold,
        uint256 reserveFactor
    ) external onlyRole(ADMIN_ROLE) {
        pools[asset] = PoolInfo({
            totalDeposits: 0,
            totalBorrows: 0,
            reserveFactor: reserveFactor,
            liquidationThreshold: liquidationThreshold,
            loanToValueRatio: ltvRatio,
            isActive: true
        });
        emit PoolCreated(asset, ltvRatio, liquidationThreshold);
    }

    function pause() external onlyRole(ADMIN_ROLE) { _pause(); }
    function unpause() external onlyRole(ADMIN_ROLE) { _unpause(); }
}
```

### CollateralVault.sol
```solidity
// SPDX-License-Identifier: MIT
pragma solidity ^0.8.20;

import "@openzeppelin/contracts/security/ReentrancyGuard.sol";
import "@openzeppelin/contracts/access/AccessControl.sol";
import "@openzeppelin/contracts/token/ERC20/IERC20.sol";

/**
 * @title CollateralVault
 * @notice Menyimpan dan mengelola jaminan (collateral) user
 */
contract CollateralVault is ReentrancyGuard, AccessControl {

    bytes32 public constant POOL_ROLE = keccak256("POOL_ROLE");

    mapping(address => mapping(address => uint256)) private _balances;
    // user => token => amount

    event CollateralDeposited(address indexed user, address indexed token, uint256 amount);
    event CollateralWithdrawn(address indexed user, address indexed token, uint256 amount);
    event CollateralTransferred(address indexed from, address indexed to, address indexed token, uint256 amount);

    error InsufficientBalance(uint256 requested, uint256 available);

    constructor() {
        _grantRole(DEFAULT_ADMIN_ROLE, msg.sender);
    }

    function depositCollateral(address token, uint256 amount) external nonReentrant {
        IERC20(token).transferFrom(msg.sender, address(this), amount);
        _balances[msg.sender][token] += amount;
        emit CollateralDeposited(msg.sender, token, amount);
    }

    function withdrawCollateral(address token, uint256 amount) external nonReentrant {
        if (_balances[msg.sender][token] < amount) {
            revert InsufficientBalance(amount, _balances[msg.sender][token]);
        }
        _balances[msg.sender][token] -= amount;
        IERC20(token).transfer(msg.sender, amount);
        emit CollateralWithdrawn(msg.sender, token, amount);
    }

    function transferCollateral(
        address from,
        address to,
        address token,
        uint256 amount
    ) external onlyRole(POOL_ROLE) {
        if (_balances[from][token] < amount) {
            revert InsufficientBalance(amount, _balances[from][token]);
        }
        _balances[from][token] -= amount;
        IERC20(token).transfer(to, amount);
        emit CollateralTransferred(from, to, token, amount);
    }

    function getCollateralBalance(address user, address token) external view returns (uint256) {
        return _balances[user][token];
    }
}
```

### InterestRateModel.sol
```solidity
// SPDX-License-Identifier: MIT
pragma solidity ^0.8.20;

/**
 * @title InterestRateModel
 * @notice Model bunga algoritmik berbasis utilisasi pool
 * @dev Menggunakan jump rate model seperti Compound
 */
contract InterestRateModel {

    uint256 public constant PRECISION = 1e18;

    // Kink point: di atas ini, bunga naik drastis
    uint256 public immutable kink;           // e.g. 0.8e18 = 80% utilization
    uint256 public immutable baseRate;       // Bunga minimum (per tahun)
    uint256 public immutable multiplier;     // Multiplier sebelum kink
    uint256 public immutable jumpMultiplier; // Multiplier setelah kink

    constructor(
        uint256 _kink,
        uint256 _baseRate,
        uint256 _multiplier,
        uint256 _jumpMultiplier
    ) {
        kink = _kink;
        baseRate = _baseRate;
        multiplier = _multiplier;
        jumpMultiplier = _jumpMultiplier;
    }

    /**
     * @notice Hitung borrow rate berdasarkan utilisasi
     * @param utilization Utilisasi pool (0 - 1e18)
     * @return Borrow rate per detik (annualized / seconds_per_year)
     */
    function getBorrowRate(uint256 utilization) external view returns (uint256) {
        if (utilization <= kink) {
            return baseRate + (multiplier * utilization / PRECISION);
        }
        uint256 normalRate = baseRate + (multiplier * kink / PRECISION);
        uint256 excessUtil = utilization - kink;
        return normalRate + (jumpMultiplier * excessUtil / PRECISION);
    }

    function getSupplyRate(uint256 utilization, uint256 reserveFactor) external view returns (uint256) {
        uint256 borrowRate = this.getBorrowRate(utilization);
        uint256 rateToPool = borrowRate * (PRECISION - reserveFactor) / PRECISION;
        return utilization * rateToPool / PRECISION;
    }
}
```

---

## 3. Alur User — End to End

```
USER JOURNEY: BORROWER
═══════════════════════════════════════════════════════════

[1] CONNECT WALLET
    User buka platform → klik "Connect Wallet"
    → MetaMask/WalletConnect popup
    → Backend verifikasi signature (EIP-712)
    → Laravel buat session + JWT
    → User masuk dashboard

[2] DEPOSIT COLLATERAL
    User pilih aset (ETH/WBTC/MATIC)
    → Approve token ke CollateralVault (ERC-20 approve)
    → Deposit ke CollateralVault.sol
    → Event on-chain ditangkap Laravel via webhook
    → Posisi user diupdate di database

[3] BORROW
    User pilih aset yang mau dipinjam (USDC/USDT)
    → Platform hitung max borrow (LTV × collateral value)
    → User input amount → konfirmasi di MetaMask
    → LendingPool.sol eksekusi borrow()
    → Stablecoin masuk ke wallet user
    → Dashboard update health factor

[4] MONITOR POSITION
    Dashboard realtime:
    • Health factor (harus > 1.0)
    • Collateral value (update dari Chainlink oracle)
    • Accrued interest
    • Alert jika health factor < 1.2 (danger zone)

[5] REPAY
    User klik Repay → input jumlah
    → Approve token ke LendingPool
    → Panggil repay() di contract
    → Bunga + principal dibayar
    → Health factor naik

[6] WITHDRAW COLLATERAL
    Setelah semua utang lunas
    → Panggil withdrawCollateral() di vault
    → Jaminan kembali ke wallet user


USER JOURNEY: LENDER (YIELD EARNER)
═══════════════════════════════════════════════════════════

[1] CONNECT WALLET → sama seperti borrower

[2] DEPOSIT KE LENDING POOL
    User pilih stablecoin (USDC/USDT)
    → Approve ke LendingPool
    → Panggil deposit()
    → User dapat "receipt token" sebagai bukti deposit

[3] EARN YIELD
    Bunga otomatis terakumulasi
    → Ditampilkan realtime di dashboard
    → APY dinamis berdasarkan utilisasi pool

[4] WITHDRAW + CLAIM INTEREST
    User klik Withdraw
    → Dapat kembali principal + bunga
    → Semua tercatat on-chain


ADMIN JOURNEY (LARAVEL DASHBOARD)
═══════════════════════════════════════════════════════════

[1] Monitor semua posisi aktif
[2] Trigger liquidation untuk posisi bermasalah
[3] Manage pool parameters (LTV, liquidation threshold)
[4] Generate laporan untuk audit/regulator
[5] Alert via Telegram jika ada anomali
```

---

## 4. Tech Stack & Tools Lengkap

### Backend (Laravel)
| Layer | Tool | Fungsi |
|---|---|---|
| Framework | Laravel 11 | Core backend |
| Language | PHP 8.3 | Runtime |
| Auth | Laravel Sanctum | API token auth |
| Queue | Laravel Horizon + Redis | Async jobs |
| Cache | Redis | Price feed, session |
| DB | PostgreSQL | Primary database |
| Search | Meilisearch | Full-text search transaksi |
| API Docs | Scramble / L5-Swagger | Auto API documentation |
| Testing | PHPUnit + Pest | Unit & feature tests |
| Web3 | web3.php | Interaksi blockchain |

### Blockchain & Smart Contract
| Layer | Tool | Fungsi |
|---|---|---|
| Language | Solidity ^0.8.20 | Smart contracts |
| Framework | Hardhat / Foundry | Development + testing |
| OpenZeppelin | v5.x | Security base contracts |
| Oracle | Chainlink | Price feed aset |
| Network (dev) | Hardhat Network | Local testing |
| Network (staging) | Polygon Mumbai | Testnet murah |
| Network (prod) | Polygon / Arbitrum | Low gas fee |
| Indexer | The Graph | Query blockchain data |
| Multisig | Gnosis Safe | Admin wallet governance |

### Frontend
| Layer | Tool | Fungsi |
|---|---|---|
| Framework | Vue 3 / Nuxt 3 | UI framework |
| Web3 | wagmi + viem | Wallet connection |
| Wallet UI | RainbowKit | Connect wallet modal |
| State | Pinia | State management |
| Charts | ApexCharts | Dashboard visualisasi |
| Styling | Tailwind CSS | UI styling |

### DevOps & Security
| Layer | Tool | Fungsi |
|---|---|---|
| Container | Docker + Docker Compose | Containerization |
| Orchestration | Kubernetes (K8s) | Production scaling |
| CI/CD | GitHub Actions | Auto deploy & test |
| Cloud | AWS / GCP | Hosting |
| Key Management | AWS KMS / HashiCorp Vault | HSM untuk signing |
| Monitoring | Grafana + Prometheus | Metrics & alerting |
| Log | Loki | Centralized logging |
| CDN | Cloudflare | DDoS protection + caching |
| Contract Audit | Slither + MythX | Static analysis security |

### Future Roadmap Tools
| Fase | Tool | Fungsi |
|---|---|---|
| v2 | zkSync / StarkNet | Layer 2 scaling |
| v2 | The Graph (subgraph) | Decentralized data indexing |
| v3 | DAO Governance | Community voting |
| v3 | Cross-chain Bridge | Multi-chain support |
| v4 | AI Risk Engine | ML untuk anomaly detection |
| v4 | Account Abstraction (ERC-4337) | Gasless transactions |

---

*Generated for DeFi Lending & Asset Management Platform*
*Clean Architecture + Web4 Approach*