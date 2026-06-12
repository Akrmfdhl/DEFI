<?php

namespace App\Application\Asset\Queries;

use App\Infrastructure\Persistence\Eloquent\Models\PriceFeedModel;

final class GetAssetPriceQuery
{
    public function execute(string $asset): ?string
    {
        return PriceFeedModel::query()->where('asset_address', strtolower($asset))->latest()->value('price_usd');
    }
}
