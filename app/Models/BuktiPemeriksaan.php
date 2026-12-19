<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuktiPemeriksaan extends Model
{
    protected $table = 'bukti_pemeriksaan';
    protected $primaryKey = 'id_bukti';

    protected $fillable = [
        'id_pemeriksaan',
        'nama_file',
        'file_path',
        'tanggal_upload',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_upload' => 'date',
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
