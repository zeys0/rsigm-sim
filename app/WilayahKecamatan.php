<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class WilayahKecamatan extends Model
{
    protected $connection = 'mysql';
    protected $table = 'wilayah_kecamatan';

    protected $fillable = [
        'id',
        'kota_id',
        'nama'
    ];
    public $timestamps = false;

    protected $hidden = [
    ];

    public function wilayah_kota()
    {
        return $this->belongsTo('App\WilayahKota', 'kota_id', 'id');
    }

    public function wilayah_kelurahan()
    {
        return $this->hasMany('App\WilayahKelurahan', 'id', 'kecamatan_id');
    }
}
