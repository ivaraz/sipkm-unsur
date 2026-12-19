<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawabanSRQ20 extends Model
{
    protected $table = 'jawaban_srq20';
    protected $primaryKey = 'id_jawaban';

    protected $fillable = [
        'id_srq',
        'no_pertanyaan',
        'jawaban',
        'skor',
    ];

    public function srq20()
    {
        return $this->belongsTo(SRQ20::class, 'id_srq', 'id_srq');
    }
}
