# API Documentation

## Wallet auth

### POST `/api/v1/auth/wallet/challenge`

```json
{ "address": "0x0000000000000000000000000000000000000001", "chain_id": 31337 }
```

### POST `/api/v1/auth/wallet/verify`

```json
{ "address": "0x0000000000000000000000000000000000000001", "chain_id": 31337, "signature": "0xsigned" }
```

## Loans

### POST `/api/v1/loans`

```json
{
  "borrow_asset": "0x0000000000000000000000000000000000000001",
  "collateral_asset": "0x0000000000000000000000000000000000000002",
  "amount": "100"
}
```

Response: `201 Created` with `pending_onchain` status.

## Pools

### GET `/api/v1/pools`

Returns active lending pools.
