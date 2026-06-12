<?php

namespace App\Application\Lending\Handlers;

use App\Application\Lending\Commands\LiquidatePositionCommand;
use App\Domain\Lending\Repositories\LoanRepositoryInterface;

final readonly class LiquidatePositionHandler
{
    public function __construct(private LoanRepositoryInterface $loans) {}

    public function handle(LiquidatePositionCommand $command): void
    {
        $this->loans->updateStatus($command->loanId, 'liquidation_requested');
    }
}
