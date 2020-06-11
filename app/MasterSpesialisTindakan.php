<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterSpesialisTindakan extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'master_spesialis_tindakan';

    protected $fillable     = [
        'master_spesialis_id',
        'master_tindakan_id',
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
