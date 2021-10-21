<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterRekanan extends Model
{
    protected $table = 'master_rekanan';
    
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
