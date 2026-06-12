<?php

namespace App\Domain\Lending\Events;

final readonly class LoanRepaid
{
    public function __construct(public int $loanId, public string $amount) {}
}
