<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogBilling extends Model
{
    protected $connection = 'mysql';
    protected $table = 'log_billing';
    protected $fillable = [
        'log_pendaftaran_id',
        'pasien_id',
        'pembayaran_total',
        'pembayaran_jenis',
        'pembayaran_debit_bank',
        'pembayaran_debit_card',
        'pembayaran_debit_transaksi',
        'pembayaran_debit_nominal',
        'pembayaran_tunai',
        'pembayaran_keterangan',
        'pemayaran_status',
        'user_id'
    ];
}
