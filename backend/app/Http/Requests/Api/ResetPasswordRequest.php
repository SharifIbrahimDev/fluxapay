<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email'    => 'required|email',
            'token'    => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required'    => 'Your email address is required.',
            'email.email'       => 'Please enter a valid email address.',

            'token.required'    => 'The password reset token is required.',
            'token.string'      => 'Token must be a valid text.',

            'password.required' => 'A new password is required.',
            'password.string'   => 'Password must be a valid text.',
            'password.min'      => 'Password must be at least 8 characters.',
            'password.confirmed'=> 'Password confirmation does not match.',
        ];
    }
}