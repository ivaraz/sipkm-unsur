<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePemeriksaanKesehatanRequest extends FormRequest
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
            'tanggal_pemeriksaan' => ['required', 'date', 'before_or_equal:today'],
            'tinggi_badan' => ['nullable', 'numeric', 'gt:0', 'max:999.99'],
            'berat_badan' => ['nullable', 'numeric', 'gt:0', 'max:999.99'],
            'tekanan_sistolik' => ['nullable', 'integer', 'between:50,300'],
            'tekanan_diastolik' => ['nullable', 'integer', 'between:30,200'],
        ];
    }
}
