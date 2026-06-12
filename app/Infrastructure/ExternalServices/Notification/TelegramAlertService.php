<?php

namespace App\Infrastructure\ExternalServices\Notification;

use Illuminate\Support\Facades\Log;

final class TelegramAlertService
{
    public function alert(string $message): void
    {
        Log::warning('telegram_alert', ['message' => $message]);
    }
}
