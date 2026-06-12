<?php

namespace App\Domain\Blockchain\ValueObjects;

final readonly class TxHash
{
    public function __construct(public string $value)
    {
        if (! preg_match('/^0x[a-fA-F0-9]{64}$/', $value)) {
            throw new \InvalidArgumentException('Invalid transaction hash.');
        }
    }
}
