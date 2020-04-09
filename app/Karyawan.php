<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $connection = 'mysql';
    protected $table = 'karyawan';
    protected $softDelete = true;

    protected $fillable = [
        'id',
        'nomor_induk',
        'tipe',
        'nama',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function logIgd()
    {
        return $this->hasMany('App\LogIgd', 'id', 'dokter_id');
    }

    public function logSpesialis()
    {
        return $this->hasMany('App\LogSpesialis', 'id', 'dokter_id');
    }

    public function tindakan_karyawan()
    {
        return $this->hasMany('App\LogTindakanKaryawan', 'karyawan_id', 'id');
    }
}
