<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodePMB extends Model
{
    protected $table = 'periode_pmb';
    protected $primaryKey = 'id_periode';

    protected $fillable = [
        'nama_periode',
        'tahun',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function mahasiswa()
    {
        return $this->hasMany(ProfilMahasiswa::class, 'id_periode', 'id_periode');
    }

    public function jadwalPemeriksaan()
    {
        return $this->hasMany(JadwalPemeriksaan::class, 'id_periode', 'id_periode');
    }
}
