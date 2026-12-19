<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SRQ20 extends Model
{
    protected $table = 'srq20';
    protected $primaryKey = 'id_srq';

    protected $fillable = [
        'id_pemeriksaan',
        'tanggal_pengisian',
        'total_skor',
        'status_screening',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengisian' => 'date',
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

    public function jawaban()
    {
        return $this->hasMany(JawabanSRQ20::class, 'id_srq', 'id_srq');
    }
}
