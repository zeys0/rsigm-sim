<?php

namespace App;
use App\logRadiologi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RadiologiImage extends Model
{
    use SoftDeletes;

    protected $connection = 'mysql';
    protected $table = 'radiologi_image';
    protected $softDelete = true;
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'id',
        'log_radiologi_id',
        'image',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    public function log_radiologi()
    {
        return $this->belongsTo('App\LogRadiologi', 'log_radiologi_id', 'id');
    }
}

