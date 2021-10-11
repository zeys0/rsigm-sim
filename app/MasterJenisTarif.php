<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterJenisTarif extends Model
{
    protected $table = "master_tarif_jenis";
    protected $connection = 'mysql';
    protected $softDelete = true;

    protected $fillable = [
        'id',
        'nama_tarif_jenis',
        'nama_alias'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function masterTarif()
    {
        return $this->hasMany('App\MasterTarif', 'id', 'tarif_jenis_id');
    }

    public function masterUnit()
    {
        return $this->hasMany('App\MasterUnit', 'id', 'tarif_jenis_id');
    }

}
