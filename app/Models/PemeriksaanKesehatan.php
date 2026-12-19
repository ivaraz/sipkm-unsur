<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemeriksaanKesehatan extends Model
{
    protected $table = 'pemeriksaan_kesehatan';
    protected $primaryKey = 'id_pemeriksaan';

    protected $fillable = [
        'id_pendaftaran',
        'id_user_petugas',
        'tanggal_pemeriksaan',
        'tinggi_badan',
        'berat_badan',
        'imt',
        'tekanan_darah',
        'tekanan_sistolik',
        'tekanan_diastolik',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pemeriksaan' => 'date',
            'tinggi_badan' => 'decimal:2',
            'berat_badan' => 'decimal:2',
            'imt' => 'decimal:2',
            'tekanan_sistolik' => 'integer',
            'tekanan_diastolik' => 'integer',
        ];
    }

    public function pendaftaran()
    {
        return $this->belongsTo(PendaftaranPemeriksaan::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'id_user_petugas', 'id_user');
    }

    public function verifikasi()
    {
        return $this->hasMany(VerifikasiPemeriksaan::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }

    public function bukti()
    {
        return $this->hasMany(BuktiPemeriksaan::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }

    public function srq20()
    {
        return $this->hasOne(SRQ20::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }

    public function hasilSPK()
    {
        return $this->hasOne(HasilSPK::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }

    public function evaluasiDokter()
    {
        return $this->hasOne(EvaluasiDokter::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }
}
