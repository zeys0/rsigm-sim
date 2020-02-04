<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterDepartemen extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'master_departemen';
    protected $softDelete   = true;

    protected $fillable = [
        'id',
        'instalasi_id',
        'nama',
        'deskripsi',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    public function master_unit()
    {
        return $this->hasMany('App\MasterUnit', 'id', 'departemen_id');
    }

    public function master_instalasi()
    {
        return $this->belongsTo('App\MasterInstalasi', 'instalasi_id', 'id');
    }
}
