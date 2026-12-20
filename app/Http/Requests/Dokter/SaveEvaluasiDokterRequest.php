<?php

namespace App\Http\Requests\Dokter;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveEvaluasiDokterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('dokter') ?? false;
    }

    public function rules(): array
    {
        return [
            'kesimpulan' => ['required', 'string', Rule::in(['Sehat', 'Tidak Sehat'])],
            'catatan' => ['nullable', 'string', 'max:10000'],
            'rekomendasi_tindak_lanjut' => ['nullable', 'required_if:kesimpulan,Tidak Sehat', 'string', 'max:10000'],
        ];
    }
}
