<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterIcd9 extends Model
{
    use SoftDeletes;

    protected $table = 'master_icd9';
    protected $fillable = [
        'kode_icd9', 'nama_icd9'
    ];
}
