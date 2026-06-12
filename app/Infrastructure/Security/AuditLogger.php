<?php

namespace App\Infrastructure\Security;

use Illuminate\Support\Facades\Log;

final class AuditLogger
{
    public function record(string $action, array $payload = []): void
    {
        Log::info('audit', ['action' => $action, 'payload' => $payload]);
    }
}
