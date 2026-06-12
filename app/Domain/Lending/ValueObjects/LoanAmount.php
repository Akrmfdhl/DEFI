<?php

namespace App\Domain\Lending\ValueObjects;

use InvalidArgumentException;

final readonly class LoanAmount
{
    public function __construct(public string $value)
    {
        if (bccomp($value, '0', 18) <= 0) {
            throw new InvalidArgumentException('Loan amount must be positive.');
        }
    }
}
