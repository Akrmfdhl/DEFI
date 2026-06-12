<?php

namespace App\Interfaces\Http\Controllers\Admin;

final class ReportController
{
    public function __invoke()
    {
        return response()->json(['status' => 'report_stub_ready']);
    }
}
