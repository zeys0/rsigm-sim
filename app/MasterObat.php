<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterObat extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'master_obat';

    protected $fillable     = [
        'id',
        'kategori_id',
        'satuan_id',
        'supplier_id',
        'nama_obat',
        'harga_jual',
    ];

    protected $hidden       = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
