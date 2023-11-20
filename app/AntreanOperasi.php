<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AntreanOperasi extends Model
{
    use SoftDeletes;

    protected $table    = 'antrean_operasi';
    protected $connection = 'mysql_rsigm_antrian';


    protected $fillable = [
        'kodebooking',
        'tanggaloperasi',
        'jenistindakan',
        'kodepoli',
        'namapoli',
        'terlaksana',
        'nopeserta',
        'lastupdate',
        'status_antrean_operasi'
    ];

    protected $dates = [
        'tanggaloperasi'
    ];

    protected $hidden = [];
}
