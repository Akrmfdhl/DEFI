<?php

namespace App\Application\Lending\Commands;

final readonly class CreateLoanCommand
{
    public function __construct(
        public int $userId,
        public string $borrowAsset,
        public string $collateralAsset,
        public string $amount,
    ) {}
}
