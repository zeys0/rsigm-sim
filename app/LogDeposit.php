<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogDeposit extends Model
{
    use SoftDeletes;
    protected $connection   = 'mysql';
    protected $table        = 'log_deposit';
    protected $softDelete   = true;

    protected $fillable = [
        'id',
        'mahasiswa_id',
        'log_type',
        'log_table',
        'log_id',
        'tanggal',
        'keterangan',
        'deposit_in',
        'deposit_out',
        'sisa_saldo',
        'user_id'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $dates = [
        'deleted_at'
    ];
}
