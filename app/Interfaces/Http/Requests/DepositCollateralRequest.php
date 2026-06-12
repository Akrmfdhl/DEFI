<?php

namespace App\Interfaces\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class DepositCollateralRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'asset' => ['required', 'regex:/^0x[a-fA-F0-9]{40}$/'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'tx_hash' => ['nullable', 'regex:/^0x[a-fA-F0-9]{64}$/'],
        ];
    }
}
