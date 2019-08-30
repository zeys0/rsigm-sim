<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogPendaftaran extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'log_pendaftaran';
    protected $softDelete   = true;

    protected $fillable     = [
        'id',
        'nomor_pendaftaran',
        'pasien_id',
        'nomor_rm',
        'datetime', 
        'user_id', 
        'instalasi_id'
    ];

    protected $hidden       = [
    ];

    public function pasien() 
    {
        return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    }

    // public function user() 
    // {
    //     return $this->belongsTo('App\Users', 'user_id', 'id');
    // }

    public function master_instalasi() 
    {
        return $this->belongsTo('App\MasterInstalasi', 'instalasi_id', 'id');
    }
}
