<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class WithdrawRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'amount'         => 'required|numeric|min:1',
            'currency'       => 'required|string|size:3',
            'bank_name'      => 'required|string',
            'account_number' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'amount.required'         => 'The withdrawal amount is required.',
            'amount.numeric'          => 'The amount must be a valid number.',
            'amount.min'              => 'The minimum withdrawal amount is 1.',

            'currency.required'       => 'The currency is required.',
            'currency.string'         => 'Invalid currency format.',
            'currency.size'           => 'Currency must be a 3‑letter code (e.g., USD).',

            'bank_name.required'      => 'The bank name is required.',
            'bank_name.string'        => 'Invalid bank name format.',

            'account_number.required' => 'The bank account number is required.',
            'account_number.string'   => 'Invalid account number format.',
        ];
    }
}