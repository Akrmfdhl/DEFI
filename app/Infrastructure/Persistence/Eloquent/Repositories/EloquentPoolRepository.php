<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\Lending\Entities\LendingPool;
use App\Domain\Lending\Repositories\PoolRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Models\PoolModel;

final class EloquentPoolRepository implements PoolRepositoryInterface
{
    public function listActive(): array
    {
        return PoolModel::query()->where('active', true)->get()->map(fn ($m) => new LendingPool($m->asset, $m->total_deposits, $m->total_borrows, $m->ltv_bps, $m->liquidation_threshold_bps, $m->active))->all();
    }

    public function upsert(LendingPool $pool): void
    {
        PoolModel::query()->updateOrCreate(['asset' => strtolower($pool->asset)], [
            'total_deposits' => $pool->totalDeposits,
            'total_borrows' => $pool->totalBorrows,
            'ltv_bps' => $pool->ltvBps,
            'liquidation_threshold_bps' => $pool->liquidationThresholdBps,
            'active' => $pool->active,
        ]);
    }
}
