# Security Checklist

## Backend

- Sanctum protected routes for private actions.
- Rate-limit blockchain endpoints.
- Validate all EVM addresses and tx hashes.
- Do not execute withdrawals from normal HTTP requests.
- Queue and audit all admin actions.
- Store secrets only in environment or secret manager.

## Smart contracts

- OpenZeppelin AccessControl, Pausable, ReentrancyGuard, SafeERC20.
- Liquidation role separated from admin role.
- Vault grants POOL_ROLE only to LendingPool.
- Test over-borrow, repay, liquidation, pause, and role failures.
- Audit before mainnet.

## Mainnet gates

- Multisig admin.
- Timelock for risky parameter changes.
- External audit.
- Static analysis via Slither.
- Monitoring and incident response runbook.
