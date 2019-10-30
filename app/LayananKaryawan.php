<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LayananKaryawan extends Model
{
    protected $connection = 'mysql';
    protected $table = 'layanan_karyawan';

    protected $fillable = [
        'id',
        'log_rawat_inap_layanan_id',
        'karyawan_id'
    ];

    public function log_rawat_inap_layanan()
    {
        return $this->belongsTo('App\LogRawatInapLayanan', 'log_rawat_inap_layanan_id', 'id');
    }

    public function karyawan()
    {
        return $this->belongsTo('App\Karyawan', 'karyawan_id', 'id');
    }
}
