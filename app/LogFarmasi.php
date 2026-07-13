<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogFarmasi extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $table = 'log_farmasi';
    protected $fillable = [
        'log_pendaftaran_id',
        'log_resep_id',
        'no_resep',
        'keterangan',
        'user_id'
    ];

    public function logFarmasiDetail()
    {
        return $this->hasMany('App\LogFarmasiDetail', 'log_farmasi_id', 'id');
    }

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function logResep()
    {
        return $this->belongsTo('App\LogResep', 'log_resep_id', 'id');
    }

    public function riwayatPasien()
    {
        return $this->belongsTo('App\RiwayatPasien', 'id', 'log_id')
            ->where('log_type', 'Farmasi');
    }

}

