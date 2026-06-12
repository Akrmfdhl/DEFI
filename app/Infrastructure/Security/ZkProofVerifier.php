<?php

namespace App\Infrastructure\Security;

final class ZkProofVerifier
{
    public function verify(array $proof): bool
    {
        return isset($proof['publicSignals']);
    }
}
