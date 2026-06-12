<?php

namespace App\Application\Lending\Commands;

final readonly class RepayLoanCommand
{
    public function __construct(public int $loanId, public int $userId, public string $amount, public ?string $txHash) {}
}
