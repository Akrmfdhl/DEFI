<?php

namespace App\Application\Blockchain\Queries;

use App\Domain\Blockchain\Repositories\TransactionRepositoryInterface;

final readonly class GetTransactionStatusQuery
{
    public function __construct(private TransactionRepositoryInterface $transactions) {}

    public function execute(string $hash): ?string
    {
        return $this->transactions->findByHash($hash)?->status;
    }
}
