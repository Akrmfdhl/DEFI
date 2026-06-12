<?php

namespace App\Domain\Blockchain\ValueObjects;

final readonly class BlockNumber
{
    public function __construct(public int $value)
    {
        if ($value < 0) {
            throw new \InvalidArgumentException('Block number cannot be negative.');
        }
    }
}
