<?php

namespace App\Support;

class PasswordRules
{
    public const COMPLEXITY_MESSAGE = 'Kata sandi minimal 8 karakter serta mengandung kombinasi huruf besar, huruf kecil, dan angka.';

    /**
     * Return standard password validation rules shared across auth and profile forms.
     *
     * @param  array<int, mixed>  $extraRules
     * @return array<int, mixed>
     */
    public static function rules(array $extraRules = []): array
    {
        return array_merge([
            'required',
            'string',
            'min:8',
            'regex:/[A-Z]/',
            'regex:/[a-z]/',
            'regex:/[0-9]/',
            'confirmed',
        ], $extraRules);
    }

    /**
     * Return Indonesian validation messages for password rules.
     *
     * @return array<string, string>
     */
    public static function messages(): array
    {
        return [
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => self::COMPLEXITY_MESSAGE,
            'password.regex' => self::COMPLEXITY_MESSAGE,
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ];
    }
}
