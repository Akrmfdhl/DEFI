<?php

namespace App\Infrastructure\Security;

final class HsmKeyManager
{
    public function keyId(): string
    {
        return 'local-dev-key';
    }
}
