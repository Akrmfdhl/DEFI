<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\User\Repositories\UserRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Models\UserModel;

final class EloquentUserRepository implements UserRepositoryInterface
{
    public function findOrCreateByWallet(string $address, int $chainId): int
    {
        $user = UserModel::query()->firstOrCreate(
            ['wallet_address' => strtolower($address), 'chain_id' => $chainId],
            ['name' => 'Wallet User', 'email' => strtolower($address).'@wallet.local']
        );

        return $user->id;
    }
}
