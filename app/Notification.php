<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';
    protected $fillable = [
        'id',
        'from_id',
        'to_id',
        'log_id',
        'log_type',
        'log_table',
        'title',
        'deskripsi',
        'url',
        'read_by',
        'status',
    ];

    public function from()
    {
        return $this->belongsTo('App\Users', 'from_id', 'id');
    }

    public function to()
    {
        return $this->belongsTo('App\Users', 'to_id', 'id');
    }

    public function readby()
    {
        return $this->belongsTo('App\Users', 'ready_by', 'id');
    }

    public function unit()
    {
        return $this->belongsTo('App\MasterUnit', 'log_id', 'id');
    }
}
