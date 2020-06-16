<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterBahan extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'master_bahan';
    protected $softDelete   = true;

    protected $fillable = [
        'id',
        'kode_bahan',
        'nama_bahan',
        'harga_beli',
        'harga_pokok',
        'harga_jual',
        'status_bahan',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $hidden = [
        'deleted_at',
    ];

}
