<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SaveJadwalPemeriksaanRequest extends FormRequest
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
            'id_periode' => ['required', 'integer', 'exists:periode_pmb,id_periode'],
            'tanggal_pemeriksaan' => ['required', 'date'],
            'jam' => ['required', 'date_format:H:i'],
            'lokasi' => ['required', 'string', 'max:100'],
        ];
    }
}
