<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class TransferRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'recipient' => 'required|string',
            'amount'   => 'required|numeric|min:0.01',
            'currency' => 'required|string|size:3',
        ];
    }

    public function messages(): array
    {
        return [
            'recipient.required' => 'Please provide the recipient\'s email or account number.',
            'recipient.string'   => 'Invalid recipient format.',

            'amount.required'    => 'The transfer amount is required.',
            'amount.numeric'     => 'The amount must be a valid number.',
            'amount.min'         => 'The amount must be at least 0.01.',

            'currency.required'  => 'The currency is required.',
            'currency.string'    => 'Invalid currency format.',
            'currency.size'      => 'Currency must be a 3‑letter code (e.g., USD).',

            'pin.required'       => 'Your transaction PIN is required for this operation.',
            'pin.string'         => 'The PIN must be a valid text.',
        ];
    }
}