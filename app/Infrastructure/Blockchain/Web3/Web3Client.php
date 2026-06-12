<?php

namespace App\Infrastructure\Blockchain\Web3;

use Illuminate\Support\Facades\Http;

final readonly class Web3Client
{
    public function __construct(private string $rpcUrl) {}

    public function call(string $method, array $params = []): mixed
    {
        $response = Http::post($this->rpcUrl, [
            'jsonrpc' => '2.0',
            'method' => $method,
            'params' => $params,
            'id' => 1,
        ])->throw()->json();

        return $response['result'] ?? null;
    }
}
