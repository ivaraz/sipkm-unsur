<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class VerifikasiBuktiPemeriksaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'status_verifikasi' => ['required', 'in:diterima,ditolak'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
