<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogIgd extends Model
{ 

    use SoftDeletes;
    protected $connection   = 'mysql';
    protected $table        = 'log_igd';

    protected $fillable = [
        'id',
        'log_pendaftaran_id',
        'igd_type',
        'form_type',
        'datetime',
        'user_id',
        'dokter_id',
        'pasien_id',
        'keluhan_utama',
        'information',
        'status',
    ];

    public function pasien()
    {
        return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    }

    public function dokter()
    {
        return $this->belongsTo('App\Karyawan', 'dokter_id', 'id');
    }

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function tindakan() 
    {
        return $this->hasMany('App\LogTindakan', 'log_id', 'id')->where('log_type', 'IGD');
    }

    public function odontogram() 
    {
        return $this->belongsTo('App\LogOdontogram', 'id', 'log_id')
            ->where('log_type', '=', 'IGD')
            ->where('keterangan', '=', 'Odontogram')
            ->orderBy('id', 'DESC');
    }

    public function mukosa() 
    {
        return $this->belongsTo('App\LogOdontogram', 'id', 'log_id')
            ->where('log_type', '=', 'IGD')
            ->where('keterangan', '=', 'Mukosa')
            ->orderBy('id', 'DESC');
    }

    public function resep()
    {
        return $this->belongsTo('App\LogResep', 'id', 'log_id')
            ->where('log_type', '=', 'IGD')
            ->where('log_table', '=', 'log_igd')
            ->orderBy('id', 'DESC');
    }
    
}
