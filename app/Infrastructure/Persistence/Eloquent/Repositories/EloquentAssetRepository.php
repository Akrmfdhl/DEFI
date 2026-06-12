<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\Asset\Entities\Asset;
use App\Domain\Asset\Repositories\AssetRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Models\AssetModel;

final class EloquentAssetRepository implements AssetRepositoryInterface
{
    public function listActive(): array
    {
        return AssetModel::query()->where('active', true)->orderBy('symbol')->get()->map(fn ($m) => $this->map($m))->all();
    }

    public function findByAddress(string $address): ?Asset
    {
        $model = AssetModel::query()->where('token_address', strtolower($address))->first();
        return $model ? $this->map($model) : null;
    }

    private function map(AssetModel $m): Asset
    {
        return new Asset($m->symbol, $m->name, $m->token_address, $m->decimals, $m->active);
    }
}
