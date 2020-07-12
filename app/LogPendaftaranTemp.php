<?php

namespace App;

use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;

class LogPendaftaranTemp extends Model
{
    protected $connection = 'mysql';
    protected $table = 'log_pendaftaran_temp';
    protected $softDelete = true;

    protected $fillable = [
        'id',
        'nomor_pendaftaran',
        'pasien_id',
        'nomor_rm',
        'datetime',
        'user_id',
        'instalasi_id',
        'unit_id',
        'information',
        'referensi_id'  // Digunakan untuk identifikasi ID Transaksi pada Klinik Integrasi (API)
    ];

    protected $hidden = [];
    protected $appends = [
        'pasien_name',
        'pasien_ktp',
        'pasien_kelamin',
        'pasien_alamat',
        'pasien_tanggal_lahir', 
        'tanggal_kunjungan', 
        'poli_unit'
    ];

    public function pasien()
    {
        return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    }

    public function pasienTemp()
    {
        return $this->belongsTo('App\PasienTemp', 'pasien_id', 'id');
    }

    public function master_instalasi()
    {
        return $this->belongsTo('App\MasterInstalasi', 'instalasi_id', 'id');
    }

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'nomor_pendaftaran', 'nomor_pendaftaran');
    }

    public function getPasienNameAttribute()
    {
        if ($this->nomor_rm != '') {
            return $this->pasien->nama;
        } else {
            return $this->pasienTemp->nama;
        }
    }

    public function getPasienKtpAttribute()
    {
        if ($this->nomor_rm != '') {
            if ($this->pasien->ktp != '') {
                return $this->pasien->ktp;
            } elseif ($this->pasien->sim) {
                return $this->pasien->sim;
            } else {
                return $this->pasien->passport;
            }
        } else {
            return $this->pasienTemp->ktp;
        }
    }

    public function getPoliUnitAttribute()
    {
        return $this->master_unit->unit;
    }

    public function getPasienKelaminAttribute()
    {
        if ($this->nomor_rm != '') {
            return $this->pasien->kelamin;
        } else {
            return $this->pasienTemp->kelamin;
        }
    }

    public function getTanggalKunjunganAttribute()
    {
        return Carbon::create(date('Y-m-d', strtotime($this->datetime)))->locale('id')->isoFormat('Do MMMM YYYY') ;
    }

    public function getPasienTanggalLahirAttribute()
    {
        if ($this->nomor_rm != '') {
            return Carbon::create(date('Y-m-d', strtotime($this->pasien->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY');
        } else {
            return Carbon::create(date('Y-m-d', strtotime($this->pasienTemp->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY');
        }
    }

    public function getPasienAlamatAttribute()
    {
        if ($this->nomor_rm != '') {
            return $this->pasien->alamat;
        } else {
            return $this->pasienTemp->alamat;
        }
    }

    public function getActionButtonAttribute()
    {
        if ($this->status == 'Ready') {
            return '<button class="btn btn-xs btn-round btn-success btn-import-data" data-id="' . $this->id . '" data-pasienid="' . $this->pasien_id . '">Tambahkan</buton>';
        } else {
            return 'Ditambahkan';
        }
    }

    public function master_unit()
    {
        return $this->belongsTo('App\MasterUnit', 'unit_id', 'id');
    }

}
