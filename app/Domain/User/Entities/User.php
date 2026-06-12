<?php

namespace App\Domain\User\Entities;

final readonly class User
{
    public function __construct(public int $id, public string $email, public ?string $name) {}
}
