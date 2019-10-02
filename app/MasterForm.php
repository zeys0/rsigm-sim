<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterForm extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'master_form';
    protected $softDelete   = true;

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}
