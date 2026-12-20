<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilSPK extends Model
{
    protected $table = 'hasil_spk';
    protected $primaryKey = 'id_hasil_spk';

    protected $fillable = [
        'id_pemeriksaan',
        'nilai_defuzzifikasi',
        'kategori_kondisi',
        'tanggal_analisis',
        'versi_metode',
    ];

    protected function casts(): array
    {
        return [
            'nilai_defuzzifikasi' => 'decimal:12',
            'tanggal_analisis' => 'date',
        ];
    }

    public function pemeriksaan()
    {
        return $this->belongsTo(
            PemeriksaanKesehatan::class,
            'id_pemeriksaan',
            'id_pemeriksaan'
        );
    }
}
