<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterTindakan extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'master_tindakan';
    protected $softDelete   = true;

    protected $fillable     = [
        'id',
        'log_type',
        'tindakan',
        'master_unit_id',
        'harga',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $hidden       = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
