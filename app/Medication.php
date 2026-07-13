<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Medication extends Model
{
    protected $table    = 'medication';
    protected $fillable = [
        'log_satusehat_id',
        'log_resep_detail_id',
        'uuid',
    ];
}
