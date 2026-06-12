<?php

namespace App\Console\Commands;

use App\Interfaces\Jobs\SyncLoanEventsJob;
use Illuminate\Console\Command;

final class SyncBlockchainEvents extends Command
{
    protected $signature = 'defi:sync-events';
    protected $description = 'Synchronize on-chain events into the database.';

    public function handle(): int
    {
        SyncLoanEventsJob::dispatch();
        $this->info('Blockchain event sync queued.');
        return self::SUCCESS;
    }
}
