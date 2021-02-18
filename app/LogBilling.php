<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class LogBilling extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $table = 'log_billing';
    protected $fillable = [
        'log_pendaftaran_id',
        'pasien_id',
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
        'user_id',
        'pasien_type'
    ];
    protected $appends = ['pendaftaran_datetime', 'pasien_nomorrm', 'pasien_nama', 'pasien_kelamin', 'grand_total'];

    public function logPendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function pasien()
    {
        if ($this->pasien_type == 'pasien_luar') {
            return $this->belongsTo('App\MasterPasienLuar', 'pasien_id', 'id');
        } else {
            return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
        }
    }

    public function riwayat_pasien()
    {
        return $this->belongsTo('App\RiwayatPasien', 'id', 'log_id')->where('log_table', '=', 'log_billing');
    }

    public function get_total_billing()
    {
        if ($this->riwayat_pasien->total_cost==0) {
            return $this->hasMany('App\RiwayatPasien', 'log_pendaftaran_id', 'log_pendaftaran_id')
                ->where('log_table', '<>', 'log_billing');
        } else {
            return $this->hasMany('App\RiwayatPasien', 'log_pendaftaran_id', 'log_pendaftaran_id')
                ->where('log_table', '=', 'log_billing');
        }
    }

    public function getPendaftaranDatetimeAttribute()
    {
        return Carbon::parse($this->logPendaftaran->datetime)->format('d-m-Y');
    }

    public function getPasienNomorrmAttribute()
    {
        return $this->pasien->nomor_rm;
    }

    public function getPasienNamaAttribute()
    {
        return $this->pasien->nama;
    }

    public function getPasienKelaminAttribute()
    {
        return $this->pasien->kelamin;
    }

    public function getGrandTotalAttribute()
    {
        if ($this->get_total_billing == null) {
            return 0;
        } else {
            return number_format($this->get_total_billing->sum('total_cost'));
        }
    }

    public function pasien_luar()
    {
        return $this->belongsTo('App\MasterPasienLuar', 'pasien_id', 'id');
    }

}
