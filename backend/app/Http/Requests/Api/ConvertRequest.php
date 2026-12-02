<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class ConvertRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'from_currency' => 'required|string',
            'to_currency'   => 'required|string',
            'amount'        => 'required|numeric|min:0.01',
        ];
    }

    public function messages(): array
    {
        return [
            'from_currency.required' => 'Please specify the currency you want to convert from.',
            'from_currency.string'   => 'The source currency must be a valid text.',

            'to_currency.required'   => 'Please specify the target currency for conversion.',
            'to_currency.string'     => 'The target currency must be a valid text.',

            'amount.required'        => 'The conversion amount is required.',
            'amount.numeric'         => 'The amount must be a valid number.',
            'amount.min'             => 'The amount must be at least 0.01.',
        ];
    }
}