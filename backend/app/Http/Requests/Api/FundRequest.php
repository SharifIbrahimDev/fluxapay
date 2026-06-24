<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class FundRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'amount'   => 'required|numeric|min:1',
            'currency' => 'required|string|size:3',
        ];
    }

    public function messages(): array
    {
        return [
            'amount.required'   => 'The funding amount is required.',
            'amount.numeric'    => 'The amount must be a valid number.',
            'amount.min'        => 'The minimum funding amount is 1.',

            'currency.required' => 'The currency is required.',
            'currency.string'   => 'Invalid currency format.',
            'currency.size'     => 'Currency must be a 3‑letter code (e.g., USD).',
        ];
    }
}