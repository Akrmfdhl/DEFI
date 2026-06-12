# DeFi Lending & Asset Management Platform

Production-oriented Laravel + Solidity monorepo for a DeFi lending, collateral, asset, oracle, liquidation, and admin monitoring platform.

This repository follows the uploaded architecture reference: Clean Architecture in Laravel, Solidity smart contracts, blockchain sync jobs, price feed workers, liquidations, Docker, CI, and tests.

## Modules

- Lending: loans, pools, collateral ratios, liquidation checks.
- Asset: token registry, price feeds, oracle sync.
- User: wallet profiles and signature-based wallet ownership.
- Blockchain: transactions, event sync, RPC gateway, contract wrappers.
- Security: immutable audit logs, KMS/HSM signing interface, rate limits.
- Contracts: LendingPool, CollateralVault, InterestRateModel, mock ERC20 and oracle.

## Fast start

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan test

cd contracts
npm install
npm test
```

## Local without Docker

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
php artisan queue:work
```

## API overview

Base path: `/api/v1`

| Method | Path | Purpose |
|---|---|---|
| POST | `/auth/wallet/challenge` | Create wallet signature challenge |
| POST | `/auth/wallet/verify` | Verify wallet signature and issue token |
| GET | `/assets` | List supported assets |
| POST | `/collateral/deposit-intents` | Create collateral deposit tracking intent |
| POST | `/loans` | Create loan request |
| GET | `/loans` | List user loans |
| POST | `/loans/{loan}/repay` | Mark repayment intent |
| GET | `/pools` | Pool stats |
| POST | `/webhooks/blockchain/events` | Receive blockchain event webhook |

## Architecture rule

```txt
Interfaces -> Application -> Domain
Infrastructure -> Application + Domain
Domain -> no Laravel, no database, no RPC
```

## Security stance

- Never store hot wallet private keys in database.
- Use KMS/HSM implementation behind `TransactionSignerInterface`.
- Decode logs by ABI and verify chain id, contract address, event signature, tx status, and confirmations.
- Admin actions must be multisig or timelocked before mainnet.
- Run smart contract static analysis before deployment.

## Test commands

```bash
php artisan test
./vendor/bin/pint --test
cd contracts && npm test
```
