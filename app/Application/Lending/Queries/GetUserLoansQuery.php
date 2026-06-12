<?php

namespace App\Application\Lending\Queries;

use App\Domain\Lending\Repositories\LoanRepositoryInterface;

final readonly class GetUserLoansQuery
{
    public function __construct(private LoanRepositoryInterface $loans) {}

    public function execute(int $userId): array
    {
        return $this->loans->listByUser($userId);
    }
}
