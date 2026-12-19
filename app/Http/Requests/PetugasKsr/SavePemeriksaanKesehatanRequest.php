<?php

namespace App\Http\Requests\PetugasKsr;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class SavePemeriksaanKesehatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('petugas_ksr') ?? false;
    }

    public function rules(): array
    {
        return [
            'tanggal_pemeriksaan' => ['required', 'date', 'before_or_equal:today'],
            'tinggi_badan' => ['required', 'numeric', 'gt:0', 'max:999.99'],
            'berat_badan' => ['required', 'numeric', 'gt:0', 'max:999.99'],
            'tekanan_sistolik' => ['required', 'integer', 'between:50,300'],
            'tekanan_diastolik' => ['required', 'integer', 'between:30,200'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $height = (float) $this->input('tinggi_badan');
                $weight = (float) $this->input('berat_badan');

                if ($height > 0 && $weight > 0 && ($weight / (($height / 100) ** 2)) > 999.99) {
                    $validator->errors()->add(
                        'tinggi_badan',
                        'Hasil IMT melebihi kapasitas penyimpanan data.'
                    );
                }
            },
        ];
    }
}
