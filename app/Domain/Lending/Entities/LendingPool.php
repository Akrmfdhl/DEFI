<?php

namespace App\Domain\Lending\Entities;

final readonly class LendingPool
{
    public function __construct(
        public string $asset,
        public string $totalDeposits,
        public string $totalBorrows,
        public int $ltvBps,
        public int $liquidationThresholdBps,
        public bool $active,
    ) {}
}
