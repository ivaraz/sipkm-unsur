<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SavePesertaRequest extends FormRequest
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
        $participant = $this->route('participant');
        $profileId = $participant?->profilMahasiswa?->id_profil_mhs;

        return [
            'name' => ['required', 'string', 'max:100'],
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'username')->ignore($participant?->id_user, 'id_user'),
            ],
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($participant?->id_user, 'id_user'),
            ],
            'password' => [$this->route('participant') ? 'nullable' : 'required', 'string', 'min:8', 'max:255'],
            'status_akun' => ['required', 'in:aktif,nonaktif'],
            'id_prodi' => ['required', 'integer', 'exists:program_studi,id_prodi'],
            'id_periode' => ['required', 'integer', 'exists:periode_pmb,id_periode'],
            'nomor_register' => [
                'required',
                'string',
                'max:30',
                Rule::unique('profil_mahasiswa', 'nomor_register')->ignore($profileId, 'id_profil_mhs'),
            ],
            'nomor_ktp' => [
                'required',
                'string',
                'max:30',
                Rule::unique('profil_mahasiswa', 'nomor_ktp')->ignore($profileId, 'id_profil_mhs'),
            ],
            'nisn' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('profil_mahasiswa', 'nisn')->ignore($profileId, 'id_profil_mhs'),
            ],
            'jenis_kelamin' => ['required', 'in:laki-laki,perempuan'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'alamat' => ['required', 'string', 'max:255'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
        ];
    }
}
