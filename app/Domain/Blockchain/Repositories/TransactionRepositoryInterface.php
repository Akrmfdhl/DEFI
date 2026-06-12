<?php

namespace App\Domain\Blockchain\Repositories;

use App\Domain\Blockchain\Entities\Transaction;

interface TransactionRepositoryInterface
{
    public function record(Transaction $transaction): void;
    public function findByHash(string $hash): ?Transaction;
}
