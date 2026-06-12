<?php

use App\Infrastructure\Persistence\Eloquent\Models\UserModel;
use Laravel\Sanctum\Sanctum;

it('creates a loan through api', function () {
    $this->seed(\Database\Seeders\AssetSeeder::class);
    $user = UserModel::query()->create(['name' => 'Tester', 'email' => 'tester@example.test']);
    Sanctum::actingAs($user);

    $response = $this->postJson('/api/v1/loans', [
        'borrow_asset' => '0x0000000000000000000000000000000000000001',
        'collateral_asset' => '0x0000000000000000000000000000000000000002',
        'amount' => '10',
    ]);

    $response->assertCreated()->assertJsonPath('data.status', 'pending_onchain');
});
