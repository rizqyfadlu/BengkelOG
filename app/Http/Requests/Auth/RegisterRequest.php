<?php

namespace App\Http\Requests\Auth;

use App\Http\Controllers\AuthController;
use App\Models\User;
use App\Support\PasswordRules;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    private ?string $normalizedPhone = null;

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
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => [
                'required',
                'email:rfc',
                'max:60',
                'unique:users,email',
                function ($attribute, $value, $fail) {
                    $parts = explode('@', strtolower(trim((string) $value)));
                    if (count($parts) !== 2) {
                        return $fail('Alamat email tidak valid.');
                    }
                    [$local, $domain] = $parts;

                    if (strlen($local) < 4 || strlen($local) > 30) {
                        return $fail('Alamat email tidak valid.');
                    }

                    $allowedDomains = ['gmail.com', 'yahoo.com', 'yahoo.co.id', 'outlook.com', 'hotmail.com', 'icloud.com', 'live.com'];
                    $isOfficialTld = preg_match('/\.(ac\.id|sch\.id|go\.id|or\.id|co\.id)$/', $domain);
                    if (!in_array($domain, $allowedDomains) && !$isOfficialTld) {
                        return $fail('Gunakan penyedia email pribadi atau institusi yang resmi.');
                    }

                    $lettersOnly = preg_replace('/[^a-z]/', '', $local);
                    if (strlen($lettersOnly) < 3 || preg_match('/(.)\1{3,}/', $local) || preg_match('/(asdf|qwer|zxcv|hjkl|yuio|123456|abcdef|testing|spam|fake|dummy|asal)/i', $local) || preg_match('/[bcdfghjklmnpqrstvwxyz]{5,}/i', $lettersOnly)) {
                        return $fail('Alamat email tidak valid atau tidak dapat digunakan.');
                    }
                },
            ],
            'phone' => [
                'required',
                'string',
                'max:25',
                function ($attribute, $value, $fail) {
                    $check = AuthController::normalizeAndValidateIndoPhone((string) $value);
                    if (!$check['valid'] || !$check['normalized']) {
                        return $fail($check['error'] ?? 'Nomor HP / WhatsApp tidak valid.');
                    }
                    $this->normalizedPhone = $check['normalized'];
                    if (User::where('phone', $this->normalizedPhone)->exists()) {
                        return $fail('Nomor HP / WhatsApp ini sudah terdaftar.');
                    }
                },
            ],
            'password' => PasswordRules::rules(),
        ];
    }

    public function messages(): array
    {
        return array_merge([
            'phone.required' => 'Nomor HP / WhatsApp wajib diisi.',
        ], PasswordRules::messages());
    }

    public function normalizedPhone(): ?string
    {
        return $this->normalizedPhone;
    }
}
