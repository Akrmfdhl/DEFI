<?php

namespace App\Application\Lending\Handlers;

use App\Application\Lending\Commands\RepayLoanCommand;
use App\Domain\Lending\Repositories\LoanRepositoryInterface;

final readonly class RepayLoanHandler
{
    public function __construct(private LoanRepositoryInterface $loans) {}

    public function handle(RepayLoanCommand $command): void
    {
        $this->loans->updateStatus($command->loanId, 'repayment_submitted', $command->txHash);
    }
}
