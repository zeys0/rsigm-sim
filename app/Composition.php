<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Composition extends Model
{
    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';


    protected $table = 'composition';
    protected $fillable = ['log_satusehat_id', 'uuid', 'status', 'status_text_diet', 'text_diet'];
}
