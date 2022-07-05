<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogBillingBayar extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $table = 'log_billing_bayar';
    protected $fillable = [
        'log_pendaftaran_id',
        'log_billing_id',
        'pasien_id',
        'pembayaran_tanggal',
        'pembayaran_total',
        'pembayaran_diskon',
        'pembayaran_bersih',
        'pembayaran_jenis',
        'pembayaran_debit_bank',
        'pembayaran_debit_card',
        'pembayaran_debit_transaksi',
        'pembayaran_debit_nominal',
        'pembayaran_tunai',
        'pembayaran_keterangan',
        'pembayaran_status',
        'user_id'
    ];

    public function karyawan()
    {
        return $this->belongsTo('App\Karyawan', 'user_id', 'id');
    }
}
