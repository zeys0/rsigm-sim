<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterAgama extends Model
{
    use SoftDeletes;
    protected $table = 'master_agama';
    protected $fillable = [
        'agama'
    ];
}
