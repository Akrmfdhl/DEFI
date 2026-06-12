<?php

namespace App\Providers;

use App\Domain\Asset\Repositories\AssetRepositoryInterface;
use App\Domain\Blockchain\Repositories\TransactionRepositoryInterface;
use App\Domain\Lending\Repositories\LoanRepositoryInterface;
use App\Domain\Lending\Repositories\PoolRepositoryInterface;
use App\Domain\User\Repositories\UserRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Repositories\EloquentAssetRepository;
use App\Infrastructure\Persistence\Eloquent\Repositories\EloquentLoanRepository;
use App\Infrastructure\Persistence\Eloquent\Repositories\EloquentPoolRepository;
use App\Infrastructure\Persistence\Eloquent\Repositories\EloquentTransactionRepository;
use App\Infrastructure\Persistence\Eloquent\Repositories\EloquentUserRepository;
use Illuminate\Support\ServiceProvider;

final class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(LoanRepositoryInterface::class, EloquentLoanRepository::class);
        $this->app->bind(PoolRepositoryInterface::class, EloquentPoolRepository::class);
        $this->app->bind(AssetRepositoryInterface::class, EloquentAssetRepository::class);
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
        $this->app->bind(TransactionRepositoryInterface::class, EloquentTransactionRepository::class);
    }
}
