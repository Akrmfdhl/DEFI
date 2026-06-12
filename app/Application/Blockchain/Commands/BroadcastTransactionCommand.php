<?php

namespace App\Application\Blockchain\Commands;

final readonly class BroadcastTransactionCommand
{
    public function __construct(public string $signedPayload) {}
}
