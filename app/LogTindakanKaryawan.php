<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogTindakanKaryawan extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'log_tindakan_karyawan';

    protected $fillable = [
        'id',
        'log_type',
        'log_table',
        'log_id',
        'tindakan_id',
        'keterangan',
        'harga',
        'user_id'
    ];

    public function layanan()
    {
        return $this->belongsTo('App\MasterLayanan', 'layanan_id', 'id');
    }

    public function tenaga_medis()
    {
        return $this->hasMany('App\LogTindakanKaryawan', 'log_rawat_inap_layanan_id', 'id');
    }

    public function karyawan()
    {
        return $this->belongsTo('App\Karyawan', 'user_id', 'id');
    }
}
