<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SepBpjs extends Model
{
    protected $table = 'sep_bpjs';

    protected $fillable = [
        'noSep',
        'tglSep',
        'jnsPelayanan',
        'kelasRawat',
        'diagnosa',
        'noRujukan',
        'poli',
        'poliEksekutif',
        'catatan',
        'noKartu',
        'nama',
        'tglLahir',
        'noMr',
        'kelamin',
        'jnsPeserta',
        'hakKelas',
        'asuransi',
        'response'
    ];
}
