<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PasienJenis extends Model
{
    use SoftDeletes;
    protected $connection   = 'mysql';
    protected $table        = 'pasien_jenis';
    protected $softDelete   = true;

    protected $fillable = [
        'id',
        'nama_pasien_jenis',
        'keterangan_pasien_jenis'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $dates = [
        'deleted_at'
    ];

    public function pasien()
    {
        return $this->hasMany('App\Pasien', 'id', 'pasien_jenis_id');
    }
}

