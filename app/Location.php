<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $table = 'master_location';

    protected $fillable = ['reference_id','name','status','description','code','reference'];

}
