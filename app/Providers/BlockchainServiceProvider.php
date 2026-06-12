<?php

namespace App\Providers;

use App\Infrastructure\Blockchain\Web3\Web3Client;
use Illuminate\Support\ServiceProvider;

final class BlockchainServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Web3Client::class, fn () => new Web3Client(config('blockchain.rpc_url')));
    }
}
