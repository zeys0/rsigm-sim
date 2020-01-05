<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterObatKategori extends Model
{
    use SoftDeletes;
    
    protected $connection = 'mysql';
    protected $table = 'master_obat_kategori';

    protected $fillable = [
        'id',
        'nama_kategori',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
