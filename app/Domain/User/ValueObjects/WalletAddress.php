<?php

namespace App\Domain\User\ValueObjects;

use InvalidArgumentException;

final readonly class WalletAddress
{
    public function __construct(public string $value)
    {
        if (! preg_match('/^0x[a-fA-F0-9]{40}$/', $value)) {
            throw new InvalidArgumentException('Invalid EVM wallet address.');
        }
    }

    public function normalized(): string
    {
        return strtolower($this->value);
    }
}
