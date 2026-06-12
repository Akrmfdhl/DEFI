<?php

namespace App\Interfaces\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

final class SyncLoanEventsJob implements ShouldQueue
{
    use Queueable;
    public function handle(): void {}
}
