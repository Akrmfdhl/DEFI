<?php

namespace App\Infrastructure\Blockchain\Web3;

final readonly class EventListener
{
    public function __construct(private Web3Client $client) {}

    public function logs(array $filter): array
    {
        return $this->client->call('eth_getLogs', [$filter]) ?? [];
    }
}
