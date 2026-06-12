<?php

namespace App\Infrastructure\ExternalServices\Fiat;

final class MidtransGateway
{
    public function createPayment(array $payload): array
    {
        return ['status' => 'stubbed', 'payload' => $payload];
    }
}
