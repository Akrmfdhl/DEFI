<?php

return [
    'default_ltv_bps' => (int) env('DEFI_DEFAULT_LTV_BPS', 7000),
    'liquidation_threshold_bps' => (int) env('DEFI_LIQUIDATION_THRESHOLD_BPS', 8000),
    'liquidation_bonus_bps' => (int) env('DEFI_LIQUIDATION_BONUS_BPS', 10500),
    'danger_health_factor' => '1.2',
];
