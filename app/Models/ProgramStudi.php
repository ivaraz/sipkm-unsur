<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramStudi extends Model
{
    protected $table = 'program_studi';
    protected $primaryKey = 'id_prodi';

    protected $fillable = [
        'id_fakultas',
        'id_user',
        'nama_prodi',
        'jenjang',
    ];

    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class, 'id_fakultas', 'id_fakultas');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function mahasiswa()
    {
        return $this->hasMany(ProfilMahasiswa::class, 'id_prodi', 'id_prodi');
    }
}
