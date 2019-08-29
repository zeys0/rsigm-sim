<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterInstalasi extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'master_instalasi';
    protected $softDelete   = true;

    protected $fillable     = [
        'id',
        'nama',
        'deskripsi',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $hidden = [
        'deleted_at'
    ];

    public function logPendaftaran() 
    {
        return $this->hasMany('App\LogPendaftaran', 'id', 'instalasi_id');
    }
}
