<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SatuSehatToken extends Model
{
    protected $table = 'satusehat_token';

    public $guarded = [];

    protected $primaryKey = 'token';

    public $incrementing = false;

    protected $casts = ['environment' => 'string', 'token' => 'string'];
}
