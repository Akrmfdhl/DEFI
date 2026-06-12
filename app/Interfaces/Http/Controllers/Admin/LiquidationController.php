<?php

namespace App\Interfaces\Http\Controllers\Admin;

use App\Interfaces\Jobs\LiquidationCheckJob;

final class LiquidationController
{
    public function __invoke()
    {
        LiquidationCheckJob::dispatch();
        return response()->json(['status' => 'queued']);
    }
}
