<?php

namespace App\Application\Asset\Commands;

final readonly class DepositCollateralCommand
{
    public function __construct(public int $userId, public string $asset, public string $amount, public ?string $txHash) {}
}
