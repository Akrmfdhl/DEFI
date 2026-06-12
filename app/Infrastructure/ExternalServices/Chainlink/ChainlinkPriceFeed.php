<?php

namespace App\Infrastructure\ExternalServices\Chainlink;

final class ChainlinkPriceFeed
{
    public function latestPrice(string $asset): string
    {
        return '0';
    }
}
