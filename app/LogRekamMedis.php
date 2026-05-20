<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\LogRekamMedisCpptType;

class LogRekamMedis extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $table = 'log_rekam_medis';

    protected $fillable = [
        'id',
        'log_pendaftaran_id',
        'tipe',
        'master_form',
        'tanggal_mulai',
        'tanggal_selesai',
        'instalasi_id',
        'unit_id',
        'kamar_id',
        'dokter_id',
        'pasien_id',
        'keluhan_utama',
        'information',
        'total',
        'status',
        'user_id',
        'sort',
        'referensi_id',
        'referensi_tabel',
        'pasien_type',
        'pasien',
        'telepon',
        'handphone',
        'estimasi',
        'tanggal_estimasi'
    ];

    public function pasien()
    {
        return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    }

    public function dokter()
    {
        return $this->belongsTo('App\Karyawan', 'dokter_id', 'id');
    }

    public function kamar()
    {
        return $this->belongsTo('App\Kamar', 'kamar_id', 'id');
    }

    public function mahasiswa()
    {
        return $this->belongsTo('App\Karyawan', 'dokter_id', 'id');
    }

    public function updatedBy()
    {
        return $this->belongsTo('App\User', 'user_id', 'id');
    }

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function unit()
    {
        return $this->belongsTo('App\MasterUnit', 'unit_id', 'id');
    }

    public function master_unit()
    {
        return $this->belongsTo('App\MasterUnit', 'unit_id', 'id');
    }

    public function tindakan()
    {
        return $this->hasMany('App\LogTindakan', 'log_id', 'id')
            ->where('log_pendaftaran_id', $this->log_pendaftaran_id);
    }

    public function tindakanLab()
    {
        return $this->hasMany('App\LogTindakan', 'log_pendaftaran_id', 'log_pendaftaran_id')
            ->where('lab_cost', '>', 0);
    }

    public function odontogram()
    {
        return $this->belongsTo('App\LogOdontogram', 'id', 'log_id')
            ->where('keterangan', '=', 'Odontogram');
    }

    public function mukosa()
    {
        return $this->belongsTo('App\LogOdontogram', 'id', 'log_id')
            ->where('keterangan', '=', 'Mukosa');
    }

    public function bahan()
    {
        return $this->hasMany('App\LogBahan', 'log_pendaftaran_id', 'id');
    }

    public function resep()
    {
        return $this->hasMany('App\LogResep', 'log_id', 'id')
            ->where('log_table', '=', 'log_rekam_medis')
            ->orderBy('id', 'DESC');
    }

    public function rujukan_dari()
    {
        return $this->belongsTo('App\Rujukan', 'id', 'riwayat_pasien_asal_id');
    }

    public function rujukan_ke()
    {
        return $this->belongsTo('App\Rujukan', 'id', 'riwayat_pasien_rujukan_id')
            ->where('riwayat_pasien_rujukan_type', 'log_rekam_medis');
    }

    public function logRekamMedisCppt()
    {
        return $this->hasMany('App\LogRekamMedisCppt', 'log_rekam_medis_id', 'id')
            ->orderBy('id', 'DESC');
    }

    public function getLogTypeAttribute()
    {
        return $this->tipe;
    }

    public function getLogStatusAttribute()
    {
        return $this->status;
    }

    public function getInfoAttribute()
    {
        return json_decode($this->attributes['information'], true);
    }
}
