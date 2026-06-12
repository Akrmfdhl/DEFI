<?php

namespace App\Domain\User\Entities;

final readonly class WalletProfile
{
    public function __construct(public int $userId, public string $address, public int $chainId, public bool $verified) {}
}
