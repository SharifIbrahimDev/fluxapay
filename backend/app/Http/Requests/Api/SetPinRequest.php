<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class SetPinRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'pin' => 'required|string|size:4|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'pin.required'   => 'A transaction PIN is required.',
            'pin.string'     => 'PIN must be a valid text.',
            'pin.size'       => 'PIN must be exactly 4 digits.',
            'pin.confirmed'  => 'PIN confirmation does not match.',
        ];
    }
}