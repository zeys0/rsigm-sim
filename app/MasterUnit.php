<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterUnit extends Model
{
    const RADIOLOGI_ID = 1;
    const ORAL_SCREENING_ID = 2;
    const IGD_ID = 7;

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
