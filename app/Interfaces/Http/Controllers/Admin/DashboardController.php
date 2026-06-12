<?php

namespace App\Interfaces\Http\Controllers\Admin;

use App\Infrastructure\Persistence\Eloquent\Models\LoanModel;
use App\Infrastructure\Persistence\Eloquent\Models\PoolModel;

final class DashboardController
{
    public function __invoke()
    {
        return response()->json([
            'loans' => LoanModel::query()->count(),
            'active_pools' => PoolModel::query()->where('active', true)->count(),
        ]);
    }
}
