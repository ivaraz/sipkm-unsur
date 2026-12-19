<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendaftaranPemeriksaan extends Model
{
    protected $table = 'pendaftaran_pemeriksaan';
    protected $primaryKey = 'id_pendaftaran';

    protected $fillable = [
        'id_profil_mhs',
        'id_jadwal',
        'metode_pemeriksaan',
        'tanggal_pendaftaran',
        'status_pendaftaran',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pendaftaran' => 'date',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(ProfilMahasiswa::class, 'id_profil_mhs', 'id_profil_mhs');
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalPemeriksaan::class, 'id_jadwal', 'id_jadwal');
    }

    public function pemeriksaan()
    {
        return $this->hasOne(PemeriksaanKesehatan::class, 'id_pendaftaran', 'id_pendaftaran');
    }
}
