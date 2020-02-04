<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterInstalasi extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'master_instalasi';
    protected $softDelete   = true;

    protected $fillable = [
        'id',
        'nama',
        'deskripsi',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function master_departemen()
    {
        return $this->hasMany('App\MasterDepartemen', 'id', 'instalasi_id');
    }

    public function logPendaftaran()
    {
        return $this->hasMany('App\LogPendaftaran', 'id', 'instalasi_id');
    }
}

