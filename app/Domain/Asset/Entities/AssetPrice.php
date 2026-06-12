<?php

namespace App\Domain\Asset\Entities;

final readonly class AssetPrice
{
    public function __construct(
        public string $assetAddress,
        public string $priceUsd,
        public int $blockNumber,
    ) {}
}
