<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogRawatInapLayanan extends Model
{
    protected $connection = 'mysql';
    protected $table = 'log_rawat_inap_layanan';

    protected $fillable = [
        'id',
        'log_rawat_inap_id',
        'layanan_id',
        'keterangan',
        'harga',
        'user_id',
        'status',
    ];

    public function layanan()
    {
        return $this->belongsTo('App\DefaultTerapiGigi', 'layanan_id', 'idterapi_gigi');
    }

    public function tenaga_medis()
    {
        return $this->hasMany('App\LayananKaryawan', 'log_rawat_inap_layanan_id', 'id');
    }

    public function karyawan()
    {
        return $this->belongsTo('App\Karyawan', 'user_id', 'id');
    }

    public function rawat_inap()
    {
        return $this->belongsTo('App\LogRawatInap', 'log_rawat_inap_id', 'id');
    }
}
