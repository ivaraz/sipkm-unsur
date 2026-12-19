<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_profil_mhs',
        'id_user_admin',
        'jumlah_pembayaran',
        'tanggal_pembayaran',
        'metode_pembayaran',
        'status_pembayaran',
        'bukti_pembayaran',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_pembayaran' => 'decimal:2',
            'tanggal_pembayaran' => 'date',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(ProfilMahasiswa::class, 'id_profil_mhs', 'id_profil_mhs');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'id_user_admin', 'id_user');
    }
}
