<?php

namespace App\Infrastructure\Blockchain\Contracts;

final readonly class LendingPoolContract
{
    public function __construct(public string $address) {}
}
