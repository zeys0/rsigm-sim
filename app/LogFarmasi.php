<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogFarmasi extends Model
{
    protected $connection = 'mysql';
    protected $table = 'log_farmasi';
    protected $fillable = [
        'log_pendaftaran_id', 'log_resep_id', 'keterangan', 'user_id'
    ];
}
