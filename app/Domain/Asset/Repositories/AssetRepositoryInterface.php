<?php

namespace App\Domain\Asset\Repositories;

use App\Domain\Asset\Entities\Asset;

interface AssetRepositoryInterface
{
    public function listActive(): array;
    public function findByAddress(string $address): ?Asset;
}
