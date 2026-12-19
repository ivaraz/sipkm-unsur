<?php

namespace App\Http\Requests\Dokter;

use Illuminate\Foundation\Http\FormRequest;

class SaveEvaluasiDokterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('dokter') ?? false;
    }

    public function rules(): array
    {
        return [
            'kesimpulan' => ['required', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:10000'],
            'rekomendasi_tindak_lanjut' => ['nullable', 'string', 'max:10000'],
        ];
    }
}
