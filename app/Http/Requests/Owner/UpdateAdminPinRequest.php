<?php

namespace App\Http\Requests\Owner;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAdminPinRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'owner';
    }

    public function rules(): array
    {
        return [
            'admin_pin' => ['required', 'digits_between:4,6'],
        ];
    }

    public function messages(): array
    {
        return [
            'admin_pin.required' => 'PIN admin baru wajib diisi.',
            'admin_pin.digits_between' => 'PIN admin harus berupa 4 sampai 6 digit angka.',
        ];
    }
}
