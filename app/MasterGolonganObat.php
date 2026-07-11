<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterGolonganObat extends Model
{
    use SoftDeletes;

    protected $connection = 'mysql';
    protected $table = 'master_golongan_obat';

    protected $fillable = [
        'kode_golongan',
        'nama_golongan',
        'status',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function masterObat()
    {
        return $this->hasMany('App\MasterObat', 'golongan_id', 'id');
    }
}

