<?php

namespace App\Application\Lending\Handlers;

use App\Application\Lending\Commands\CreateLoanCommand;
use App\Domain\Lending\Entities\Loan;
use App\Domain\Lending\Repositories\LoanRepositoryInterface;

final readonly class CreateLoanHandler
{
    public function __construct(private LoanRepositoryInterface $loans) {}

    public function handle(CreateLoanCommand $command): Loan
    {
        return $this->loans->create(new Loan(
            id: null,
            userId: $command->userId,
            borrowAsset: strtolower($command->borrowAsset),
            collateralAsset: strtolower($command->collateralAsset),
            principalAmount: $command->amount,
            status: 'pending_onchain',
        ));
    }
}
