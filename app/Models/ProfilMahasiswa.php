<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilMahasiswa extends Model
{
    use HasFactory;

    protected $table = 'profil_mahasiswa';
    protected $primaryKey = 'id_profil_mhs';

    protected $fillable = [
        'id_user',
        'id_prodi',
        'id_periode',
        'nomor_register',
        'nomor_ktp',
        'nisn',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'nomor_telepon',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'id_prodi', 'id_prodi');
    }

    public function periode()
    {
        return $this->belongsTo(PeriodePMB::class, 'id_periode', 'id_periode');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_profil_mhs', 'id_profil_mhs');
    }

    public function pendaftaranPemeriksaan()
    {
        return $this->hasOne(PendaftaranPemeriksaan::class, 'id_profil_mhs', 'id_profil_mhs');
    }
}
