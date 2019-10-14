<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Radiologi_Image extends Model
{
    protected $connection = 'mysql';
    protected $table = 'radiologi_Image';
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
