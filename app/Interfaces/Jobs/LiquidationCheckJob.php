<?php

namespace App\Interfaces\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Infrastructure\Persistence\Eloquent\Models\LoanModel;

final class LiquidationCheckJob implements ShouldQueue
{
    use Queueable;
    public function handle(): void
    {
        LoanModel::query()->where('status', 'active')->update(['metadata->last_liquidation_check' => now()->toISOString()]);
    }
}
