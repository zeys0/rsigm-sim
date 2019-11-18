<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class WilayahKecamatan extends Model
{
    protected $connection = 'mysql';
    protected $table = 'wilayah_kecamatan';

    protected $fillable = [
        'id',
        'provinsi_id',
        'nama'
    ];

    protected $hidden = [
    ];

    public function wilayah_propinsi()
    {
        return $this->belongsTo('App\WilayahProvinsi', 'provinsi_id', 'id');
    }

    public function wilayah_kecamatan()
    {
        return $this->hasMany('App\WilayahKecamatan', 'id', 'kota_id');
    }
}
