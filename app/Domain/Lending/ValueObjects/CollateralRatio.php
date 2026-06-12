<?php

namespace App\Domain\Lending\ValueObjects;

final readonly class CollateralRatio
{
    public function __construct(public int $basisPoints)
    {
        if ($basisPoints < 0 || $basisPoints > 10000) {
            throw new \InvalidArgumentException('Ratio must be between 0 and 10000 bps.');
        }
    }

    public function asDecimal(): string
    {
        return bcdiv((string) $this->basisPoints, '10000', 18);
    }
}
