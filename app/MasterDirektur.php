<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterDirektur extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'master_direktur';

    protected $fillable     = [
        'id',
        'nama',
        'created_at',
        'updated_at',
    ];

    protected $hidden       = [
        'created_at',
        'updated_at'
    ];
}
