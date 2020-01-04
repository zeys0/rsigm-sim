<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use SoftDelete;

class MasterObatSatuan extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'master_obat_satuan';
    protected $softDelete   = true;

    protected $fillable     = [
        'id',
        'nama_satuan',
    ];

    protected $hidden       = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
