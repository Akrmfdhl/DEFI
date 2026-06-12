# Testing

## Laravel

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan test
```

## Contracts

```bash
cd contracts
npm install
npm test
```

## CI

GitHub Actions runs Laravel tests, Pint, and Hardhat tests.
