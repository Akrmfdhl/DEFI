<?php

namespace App\Domain\Lending\Events;

final readonly class CollateralLiquidated
{
    public function __construct(public int $loanId, public string $debtAmount, public string $collateralSeized) {}
}
