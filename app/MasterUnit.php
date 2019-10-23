<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterUnit extends Model
{
    const UNIT_RADIOLOGI_ID = 1;

    protected $connection = 'mysql';
    protected $table = 'master_unit';
    protected $softDelete = true;

    protected $fillable = [
        'id',
        'unit',
        'log_type',
        'log_table',
        'deskripsi',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $hidden = [
        'deleted_at',
    ];
}
