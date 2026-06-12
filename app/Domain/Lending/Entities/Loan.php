<?php

namespace App\Domain\Lending\Entities;

final readonly class Loan
{
    public function __construct(
        public ?int $id,
        public int $userId,
        public string $borrowAsset,
        public string $collateralAsset,
        public string $principalAmount,
        public string $status,
        public ?string $txHash = null,
    ) {}
}
