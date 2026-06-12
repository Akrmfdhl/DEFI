<?php

namespace App\Domain\User\Repositories;

interface UserRepositoryInterface
{
    public function findOrCreateByWallet(string $address, int $chainId): int;
}
