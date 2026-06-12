<?php

namespace App\Domain\Asset\Entities;

final readonly class Asset
{
    public function __construct(
        public string $symbol,
        public string $name,
        public string $tokenAddress,
        public int $decimals,
        public bool $active,
    ) {}
}
