MasterDiagnoasa.php<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterDiagnosa extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'master_diagnosa';
    protected $softDelete   = true;

    protected $fillable     = [
        'id',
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
