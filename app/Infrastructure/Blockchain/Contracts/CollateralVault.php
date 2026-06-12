<?php

namespace App\Infrastructure\Blockchain\Contracts;

final readonly class CollateralVault
{
    public function __construct(public string $address) {}
}
