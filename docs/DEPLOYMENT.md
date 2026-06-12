# Deployment

## Staging

1. Deploy contracts to testnet.
2. Copy contract addresses into environment variables.
3. Run migrations and seeders.
4. Start queue workers.
5. Enable webhook or scheduled event polling.

## Production

- Use managed PostgreSQL and Redis.
- Use KMS/HSM for signing.
- Use multisig admin ownership.
- Run full smart contract audit.
- Freeze ABI and contract addresses per network in `config/contracts.php`.
