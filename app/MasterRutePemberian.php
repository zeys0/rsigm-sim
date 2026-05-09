<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterRutePemberian extends Model
{
    use SoftDeletes;

    protected $connection = 'mysql';
    protected $table = 'master_rute_pemberian';

    protected $fillable = [
        'kode_rute',
        'nama_rute',
        'deskripsi',
        'status',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function masterObat()
    {
        return $this->hasMany('App\MasterObat', 'rute_pemberian_id', 'id');
    }
}
