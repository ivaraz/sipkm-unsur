<?php

namespace App\Http\Requests\Mahasiswa;

use Illuminate\Foundation\Http\FormRequest;

class StoreSrq20Request extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('mahasiswa') ?? false;
    }

    public function rules(): array
    {
        return [
            'jawaban' => ['required', 'array', 'size:20'],
            'jawaban.*' => ['required', 'in:ya,tidak'],
        ];
    }
}
