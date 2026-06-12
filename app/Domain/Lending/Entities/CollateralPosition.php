<?php

namespace App\Domain\Lending\Entities;

final readonly class CollateralPosition
{
    public function __construct(
        public int $userId,
        public string $asset,
        public string $amount,
        public string $valueUsd,
    ) {}
}
