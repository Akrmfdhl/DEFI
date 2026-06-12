<?php

namespace App\Infrastructure\Blockchain\Contracts;

final readonly class OracleContract
{
    public function __construct(public string $address) {}
}
