<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Passkeys\Contracts\PasskeyUser;
use Laravel\Passkeys\Passkey;
use Laravel\Passkeys\PasskeyAuthenticatable;
use Laravel\Passkeys\Passkeys;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements PasskeyUser
{
    use HasFactory, Notifiable, HasRoles, PasskeyAuthenticatable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'status_akun',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the passkeys associated with the user.
     *
     * @return HasMany<Passkey, $this>
     */
    public function passkeys(): HasMany
    {
        return $this->hasMany(Passkeys::passkeyModel(), 'user_id', 'id_user');
    }

    public function fakultas()
    {
        return $this->hasOne(Fakultas::class, 'id_user', 'id_user');
    }

    public function programStudi()
    {
        return $this->hasOne(ProgramStudi::class, 'id_user', 'id_user');
    }

    public function profilMahasiswa()
    {
        return $this->hasOne(ProfilMahasiswa::class, 'id_user', 'id_user');
    }

    public function pembayaranDivalidasi()
    {
        return $this->hasMany(Pembayaran::class, 'id_user_admin', 'id_user');
    }

    public function jadwalDibuat()
    {
        return $this->hasMany(JadwalPemeriksaan::class, 'id_user_admin', 'id_user');
    }

    public function pemeriksaanDitangani()
    {
        return $this->hasMany(PemeriksaanKesehatan::class, 'id_user_petugas', 'id_user');
    }

    public function verifikasiPemeriksaan()
    {
        return $this->hasMany(VerifikasiPemeriksaan::class, 'id_user', 'id_user');
    }

    public function evaluasiDokter()
    {
        return $this->hasMany(EvaluasiDokter::class, 'id_user_dokter', 'id_user');
    }

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_user', 'id_user');
    }
}
