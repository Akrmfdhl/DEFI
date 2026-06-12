<?php

namespace App\Interfaces\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

final class LoanResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id ?? null,
            'borrow_asset' => $this->borrowAsset ?? $this->borrow_asset ?? null,
            'collateral_asset' => $this->collateralAsset ?? $this->collateral_asset ?? null,
            'amount' => $this->principalAmount ?? $this->principal_amount ?? null,
            'status' => $this->status ?? null,
            'tx_hash' => $this->txHash ?? $this->tx_hash ?? null,
        ];
    }
}
