<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class WilayahKota extends Model
{
    protected $connection = 'mysql';
    protected $table = 'wilayah_kota';

    protected $fillable = [
        'id',
        'provinsi_id',
        'nama'
    ];
    public $timestamps = false;

    protected $hidden = [
    ];

    public function wilayah_provinsi()
    {
        return $this->belongsTo('App\WilayahProvinsi', 'provinsi_id', 'id');
    }

    public function wilayah_kecamatan()
    {
        return $this->hasMany('App\WilayahKecamatan', 'id', 'kota_id');
    }
}
