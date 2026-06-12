<?php

namespace App\Domain\Lending\Events;

final readonly class LoanCreated
{
    public function __construct(public int $loanId, public int $userId) {}
}
