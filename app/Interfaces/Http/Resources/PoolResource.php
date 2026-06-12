<?php

namespace App\Interfaces\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

final class PoolResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'asset' => $this->asset,
            'total_deposits' => $this->totalDeposits,
            'total_borrows' => $this->totalBorrows,
            'ltv_bps' => $this->ltvBps,
            'liquidation_threshold_bps' => $this->liquidationThresholdBps,
            'active' => $this->active,
        ];
    }
}
