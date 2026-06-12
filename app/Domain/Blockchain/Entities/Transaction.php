<?php

namespace App\Domain\Blockchain\Entities;

final readonly class Transaction
{
    public function __construct(
        public string $hash,
        public int $chainId,
        public string $status,
        public ?int $blockNumber,
        public array $payload = [],
    ) {}
}
