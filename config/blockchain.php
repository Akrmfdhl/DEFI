<?php

return [
    'chain_id' => env('BLOCKCHAIN_CHAIN_ID', 31337),
    'rpc_url' => env('BLOCKCHAIN_RPC_URL', 'http://127.0.0.1:8545'),
    'confirmations' => (int) env('BLOCKCHAIN_CONFIRMATIONS', 1),
];
