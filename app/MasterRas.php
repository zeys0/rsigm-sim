<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterRas extends Model
{
    use SoftDeletes;
    protected $table = 'master_ras';
    protected $fillable = [
        'ras'
    ];
}
