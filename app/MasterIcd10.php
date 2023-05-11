<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterIcd10 extends Model
{
    use SoftDeletes;

    protected $table = 'master_icd10';
    protected $fillable = [
        'kode_icd10', 'nama_icd10'
    ];
}
