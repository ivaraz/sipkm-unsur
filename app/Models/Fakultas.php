<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fakultas extends Model
{
    protected $table = 'fakultas';
    protected $primaryKey = 'id_fakultas';

    protected $fillable = [
        'id_user',
        'nama_fakultas',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function programStudi()
    {
        return $this->hasMany(ProgramStudi::class, 'id_fakultas', 'id_fakultas');
    }
}
