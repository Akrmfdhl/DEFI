<?php

namespace App\Infrastructure\Blockchain\Web3;

final readonly class ContractInteractor
{
    public function __construct(private Web3Client $client) {}

    public function getTransactionReceipt(string $hash): ?array
    {
        return $this->client->call('eth_getTransactionReceipt', [$hash]);
    }
}
