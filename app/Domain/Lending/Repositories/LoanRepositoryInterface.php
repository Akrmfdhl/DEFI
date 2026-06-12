<?php

namespace App\Domain\Lending\Repositories;

use App\Domain\Lending\Entities\Loan;

interface LoanRepositoryInterface
{
    public function create(Loan $loan): Loan;
    public function findById(int $id): ?Loan;
    public function listByUser(int $userId): array;
    public function updateStatus(int $id, string $status, ?string $txHash = null): void;
}
