<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'phone'    => 'required|string|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required'    => 'Your full name is required.',
            'name.string'      => 'Name must be a valid text.',
            'name.max'         => 'Name cannot exceed 255 characters.',

            'email.required'   => 'Your email address is required.',
            'email.string'     => 'Email must be a valid text.',
            'email.email'      => 'Please enter a valid email address (e.g., user@example.com).',
            'email.max'        => 'Email cannot exceed 255 characters.',
            'email.unique'     => 'This email is already registered. Please login or use a different email.',

            'phone.required'   => 'Your phone number is required.',
            'phone.string'     => 'Phone number must be a valid text.',
            'phone.unique'     => 'This phone number is already associated with an account.',

            'password.required' => 'A password is required.',
            'password.string'   => 'Password must be a valid text.',
            'password.min'      => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}