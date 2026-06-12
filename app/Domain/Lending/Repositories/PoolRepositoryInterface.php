<?php

namespace App\Domain\Lending\Repositories;

use App\Domain\Lending\Entities\LendingPool;

interface PoolRepositoryInterface
{
    public function listActive(): array;
    public function upsert(LendingPool $pool): void;
}
