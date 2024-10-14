<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Observation extends Model
{
    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';


    protected $table = 'observation';
    protected $fillable = ['log_satusehat_id', 'uuid', 'type', 'value', 'status'];
}
