<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\Blockchain\Entities\Transaction;
use App\Domain\Blockchain\Repositories\TransactionRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Models\TransactionModel;

final class EloquentTransactionRepository implements TransactionRepositoryInterface
{
    public function record(Transaction $transaction): void
    {
        TransactionModel::query()->updateOrCreate(['hash' => strtolower($transaction->hash)], [
            'chain_id' => $transaction->chainId,
            'status' => $transaction->status,
            'block_number' => $transaction->blockNumber,
            'payload' => $transaction->payload,
        ]);
    }

    public function findByHash(string $hash): ?Transaction
    {
        $m = TransactionModel::query()->where('hash', strtolower($hash))->first();
        return $m ? new Transaction($m->hash, $m->chain_id, $m->status, $m->block_number, $m->payload ?? []) : null;
    }
}
