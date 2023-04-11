<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterDiagnosa extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'master_diagnosa';
    // protected $softDelete   = true;
    use SoftDeletes;

    protected $fillable     = [
        'id',
        'kode_diagnosa',
        'kode_icd9',
        'kode_icd10',
        'log_type',
        'diagnosa',
        'master_unit_id',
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
