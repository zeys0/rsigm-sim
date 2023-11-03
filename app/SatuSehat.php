<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SatuSehat extends Model
{
    protected $table = 'log_satu_sehat';

    protected $fillable = [
        'id_satusehat_pasien',
        'nama_pasien',
        'id_satusehat_nakes',
        'nama_nakes'
    ];
}
