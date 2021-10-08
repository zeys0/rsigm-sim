<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterFaskesEksternal extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $table = 'master_faskes_eksternal';
    protected $softDelete = true;

    protected $fillable = [
        'id',
        'nama',
        'alamat',
        'telepon',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $dates = [
        'deleted_at',
    ];
}
