<?php

it('accepts blockchain webhook payload', function () {
    $response = $this->postJson('/webhooks/blockchain/events', [
        'events' => [['name' => 'Deposited', 'tx_hash' => '0x'.str_repeat('a', 64)]],
    ]);

    $response->assertOk()->assertJsonPath('received', 1);
});
