<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalPemeriksaan extends Model
{
    protected $table = 'jadwal_pemeriksaan';
    protected $primaryKey = 'id_jadwal';

    protected $fillable = [
        'id_user_admin',
        'id_periode',
        'tanggal_pemeriksaan',
        'jam',
        'lokasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pemeriksaan' => 'date',
        ];
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'id_user_admin', 'id_user');
    }

    public function periode()
    {
        return $this->belongsTo(PeriodePMB::class, 'id_periode', 'id_periode');
    }

    public function pendaftaran()
    {
        return $this->hasMany(PendaftaranPemeriksaan::class, 'id_jadwal', 'id_jadwal');
    }
}
