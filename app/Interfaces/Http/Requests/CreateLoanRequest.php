<?php

namespace App\Interfaces\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class CreateLoanRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'borrow_asset' => ['required', 'regex:/^0x[a-fA-F0-9]{40}$/'],
            'collateral_asset' => ['required', 'regex:/^0x[a-fA-F0-9]{40}$/'],
            'amount' => ['required', 'numeric', 'gt:0'],
        ];
    }
}
