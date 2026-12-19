<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BuatLaporanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'jenis_laporan' => ['required', 'in:keseluruhan,periode_pmb,fakultas,program_studi'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'id_periode' => ['nullable', 'integer', 'exists:periode_pmb,id_periode'],
            'id_fakultas' => ['nullable', 'integer', 'exists:fakultas,id_fakultas'],
            'id_prodi' => ['nullable', 'integer', 'exists:program_studi,id_prodi'],
        ];
    }
}
