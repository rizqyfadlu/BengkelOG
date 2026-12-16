<?php

namespace App\Http\Requests\Auth;

use App\Support\PasswordRules;
use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('email')) {
            $this->merge([
                'email' => strtolower(trim((string) $this->input('email'))),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'exists:users,email'],
            'expires' => ['required', 'integer'],
            'token' => ['required', 'string'],
            'password' => PasswordRules::rules(),
        ];
    }

    public function messages(): array
    {
        return array_merge([
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.exists' => 'Akun dengan email tersebut tidak ditemukan.',
            'expires.required' => 'Tautan reset tidak valid atau sudah kedaluwarsa.',
            'expires.integer' => 'Tautan reset tidak valid atau sudah kedaluwarsa.',
            'token.required' => 'Token reset kata sandi tidak valid.',
        ], PasswordRules::messages());
    }
}
