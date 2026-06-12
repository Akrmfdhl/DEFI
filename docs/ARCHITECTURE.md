# Architecture

This platform follows a Clean Architecture split:

- Domain: pure business concepts and interfaces.
- Application: commands, handlers, queries, workflow orchestration.
- Infrastructure: Eloquent, Redis, RPC clients, external services, HSM/KMS adapters.
- Interfaces: HTTP controllers, middleware, requests, resources, jobs.
- Contracts: Solidity protocol layer.

## Request flow

```txt
HTTP Request
  -> FormRequest validation
  -> Controller
  -> Application command/query
  -> Domain repository interface
  -> Infrastructure implementation
  -> Database / RPC / Queue
```

## Blockchain flow

```txt
Contract event
  -> webhook or polling command
  -> EventListener/Web3Client
  -> TransactionRepository
  -> Application handler
  -> Loan/Collateral/Pool database state
```
