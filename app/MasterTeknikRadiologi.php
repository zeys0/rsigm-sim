<?php


namespace App;


use Illuminate\Database\Eloquent\Model;

class MasterTeknikRadiologi extends Model
{
    protected $connection = 'mysql';
    protected $table = 'master_teknik_radiologi';
    protected $softDelete = true;

    protected $fillable = [
        'id',
        'nama',
        'tipe',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
