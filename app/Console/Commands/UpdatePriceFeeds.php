<?php

namespace App\Console\Commands;

use App\Interfaces\Jobs\PriceFeedUpdateJob;
use Illuminate\Console\Command;

final class UpdatePriceFeeds extends Command
{
    protected $signature = 'defi:update-price-feeds';
    protected $description = 'Pull prices from oracle providers.';

    public function handle(): int
    {
        PriceFeedUpdateJob::dispatch();
        $this->info('Price feed update queued.');
        return self::SUCCESS;
    }
}
