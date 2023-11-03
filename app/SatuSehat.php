<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SatuSehat extends Model
{
    protected $table = 'log_satu_sehat';

    protected $fillable = [
        'uuid',
        'id_satusehat_pasien',
        'nama_pasien',
        'id_satusehat_nakes',
        'nama_nakes',
        'waktu_datang',
        'waktu_proses_mulai',
        'waktu_proses_selesai',
        'waktu_pulang',
        'id_lokasi',
        'nama_lokasi',
        'id_organisasi'
    ];
}
