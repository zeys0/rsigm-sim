<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Procedure extends Model
{
    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';


    protected $table = 'procedure';
    protected $fillable = ['log_satusehat_id', 'uuid', 'status'];
}
