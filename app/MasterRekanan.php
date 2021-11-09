<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterRekanan extends Model
{
    use SoftDeletes;
    protected $table        = 'master_rekanan';
    protected $connection   = 'mysql';


    protected $fillable = [
        'id',
        'nama',
        'alamat',
        'email',
        'telepon',
        'status'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}
