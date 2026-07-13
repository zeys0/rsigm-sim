<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterSediaan extends Model
{
    use SoftDeletes;

    protected $connection = 'mysql';
    protected $table = 'master_sediaan';

    protected $fillable = [
        'kode_sediaan',
        'nama_sediaan',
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
        return $this->hasMany('App\MasterObat', 'sediaan_id', 'id');
    }
}

