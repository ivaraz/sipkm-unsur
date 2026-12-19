<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluasiDokter extends Model
{
    protected $table = 'evaluasi_dokter';
    protected $primaryKey = 'id_evaluasi';

    protected $fillable = [
        'id_pemeriksaan',
        'id_user_dokter',
        'tanggal_evaluasi',
        'kesimpulan',
        'catatan',
        'rekomendasi_tindak_lanjut',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_evaluasi' => 'date',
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

    public function dokter()
    {
        return $this->belongsTo(User::class, 'id_user_dokter', 'id_user');
    }
}
