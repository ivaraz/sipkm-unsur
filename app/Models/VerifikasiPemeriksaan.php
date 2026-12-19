<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerifikasiPemeriksaan extends Model
{
    protected $table = 'verifikasi_pemeriksaan';
    protected $primaryKey = 'id_verifikasi';

    protected $fillable = [
        'id_pemeriksaan',
        'id_user',
        'tanggal_verifikasi',
        'status_verifikasi',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_verifikasi' => 'datetime',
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

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
