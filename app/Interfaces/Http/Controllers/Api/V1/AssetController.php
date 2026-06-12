<?php

namespace App\Interfaces\Http\Controllers\Api\V1;

use App\Domain\Asset\Repositories\AssetRepositoryInterface;

final readonly class AssetController
{
    public function index(AssetRepositoryInterface $assets)
    {
        return response()->json(['data' => $assets->listActive()]);
    }
}
