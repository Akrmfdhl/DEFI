<?php

namespace App\Domain\Lending\ValueObjects;

final readonly class InterestRate
{
    public function __construct(public int $annualBps)
    {
        if ($annualBps < 0) {
            throw new \InvalidArgumentException('Interest rate cannot be negative.');
        }
    }
}
