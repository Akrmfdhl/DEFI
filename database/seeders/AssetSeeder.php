<?php

namespace Database\Seeders;

use App\Infrastructure\Persistence\Eloquent\Models\AssetModel;
use App\Infrastructure\Persistence\Eloquent\Models\PoolModel;
use Illuminate\Database\Seeder;

final class AssetSeeder extends Seeder
{
    public function run(): void
    {
        $assets = [
            ['symbol' => 'USDC', 'name' => 'USD Coin', 'token_address' => '0x0000000000000000000000000000000000000001', 'decimals' => 6],
            ['symbol' => 'WETH', 'name' => 'Wrapped Ether', 'token_address' => '0x0000000000000000000000000000000000000002', 'decimals' => 18],
            ['symbol' => 'WBTC', 'name' => 'Wrapped Bitcoin', 'token_address' => '0x0000000000000000000000000000000000000003', 'decimals' => 8],
        ];

        foreach ($assets as $asset) {
            AssetModel::query()->updateOrCreate(['symbol' => $asset['symbol']], $asset + ['active' => true]);
            PoolModel::query()->updateOrCreate(['asset' => strtolower($asset['token_address'])], [
                'total_deposits' => 0,
                'total_borrows' => 0,
                'ltv_bps' => config('defi.default_ltv_bps'),
                'liquidation_threshold_bps' => config('defi.liquidation_threshold_bps'),
                'active' => true,
            ]);
        }
    }
}
