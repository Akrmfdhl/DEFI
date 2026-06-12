<?php

namespace App\Infrastructure\Blockchain\Signing;

interface TransactionSigner
{
    public function sign(array $payload): string;
}
