<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RadiologiImage extends Model
{
    protected $connection = 'mysql';
    protected $table = 'radiologi_image';
    protected $softDelete = true;

    protected $fillable = [
        'id',
        'log_radiologi_id',
        'image',
    ];

    protected $hidden = [
        'deleted_at',
    ];
}
