<?php

namespace App\Application\Lending\Queries;

use App\Domain\Lending\Repositories\PoolRepositoryInterface;

final readonly class GetPoolStatsQuery
{
    public function __construct(private PoolRepositoryInterface $pools) {}

    public function execute(): array
    {
        return $this->pools->listActive();
    }
}
