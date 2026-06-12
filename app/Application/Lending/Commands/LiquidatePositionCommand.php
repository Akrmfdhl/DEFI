<?php

namespace App\Application\Lending\Commands;

final readonly class LiquidatePositionCommand
{
    public function __construct(public int $loanId, public string $liquidatorAddress) {}
}
