<?php

namespace App\Console\Commands;

use App\Interfaces\Jobs\LiquidationCheckJob;
use Illuminate\Console\Command;

final class ProcessLiquidations extends Command
{
    protected $signature = 'defi:process-liquidations';
    protected $description = 'Check undercollateralized positions and queue liquidations.';

    public function handle(): int
    {
        LiquidationCheckJob::dispatch();
        $this->info('Liquidation check queued.');
        return self::SUCCESS;
    }
}
