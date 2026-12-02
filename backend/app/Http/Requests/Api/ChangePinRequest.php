<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class ChangePinRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'old_pin' => 'required|string|size:4',
            'new_pin'  => 'required|string|size:4|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'old_pin.required' => 'Your current transaction PIN is required.',
            'old_pin.string'   => 'Old PIN must be a valid text.',
            'old_pin.size'     => 'Old PIN must be exactly 4 digits.',

            'new_pin.required' => 'A new transaction PIN is required.',
            'new_pin.string'   => 'New PIN must be a valid text.',
            'new_pin.size'     => 'New PIN must be exactly 4 digits.',
            'new_pin.confirmed'=> 'New PIN confirmation does not match.',
        ];
    }
}