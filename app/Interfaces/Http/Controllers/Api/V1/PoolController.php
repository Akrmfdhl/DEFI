<?php

namespace App\Interfaces\Http\Controllers\Api\V1;

use App\Application\Lending\Queries\GetPoolStatsQuery;
use App\Interfaces\Http\Resources\PoolResource;

final readonly class PoolController
{
    public function index(GetPoolStatsQuery $query)
    {
        return PoolResource::collection($query->execute());
    }
}
