<?php

namespace App;

use App\Models\LogType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class LogPendaftaran extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $table = 'log_pendaftaran';

    protected $fillable = [
        'id',
        'nomor_pendaftaran',
        'pasien_type',
        'tipe',
        'pasien_id',
        'nomor_rm',
        'datetime',
        'user_id',
        'instalasi_id',
        'unit_id',
        'information',
        'referensi_id', // Digunakan untuk identifikasi ID Transaksi pada Klinik Integrasi (API)
        'dokter_eksternal_id',
        'faskes_eksternal_id',
        'noSep',        // ini digunakan untuk keperluan BPJS
        'noKartu',      // ini digunakan untuk keperluan BPJS
        'uuid_satusehat',
        'sep_bpjs_id',   // ini digunakan untuk keperluan BPJS
        'status_pasien'
    ];

    protected $appends = ['tanggal'];

    protected $hidden = [];

    public function pasien()
    {
        return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    }

    public function master_instalasi()
    {
        return $this->belongsTo('App\MasterInstalasi', 'instalasi_id', 'id');
    }

    public function masterUnit()
    {
        return $this->belongsTo('App\MasterUnit', 'unit_id', 'id');
    }

    public function riwayat_pasien()
    {
        return $this->hasMany('App\RiwayatPasien', 'log_pendaftaran_id', 'id')->orderBy('sort_riwayat_pasien', 'asc');
    }

    public function get_dokter_riwayat_pasien()
    {
        return $this->hasOne('App\RiwayatPasien', 'log_pendaftaran_id', 'id')
            ->where('unit_id', $this->unit_id)
            ->where('log_type', '!=', 'Pendaftaran');
    }

    public function log_radiologi()
    {
        return $this->hasMany('App\LogRadiologi', 'log_pendaftaran_id', 'id');
    }

    public function log_spesialis()
    {
        // return $this->hasMany('App\LogSpesialis', 'log_pendaftaran_id', 'id')->select('status');
        return $this->hasMany('App\LogSpesialis', 'log_pendaftaran_id', 'id');
    }

    public function log_igd()
    {
        return $this->hasMany('App\LogIgd', 'log_pendaftaran_id', 'id')->select('status');
    }

    public function log_oralscreening()
    {
        return $this->hasMany('App\LogOralScreening', 'log_pendaftaran_id', 'id')->select('status');
    }

    public function log_klinik_integrasi()
    {
        return $this->belongsTo('App\LogKlinikIntegrasi', 'id', 'log_pendaftaran_id');
    }

    public function log_rawatinap()
    {
        return $this->hasMany('App\LogRawatInap', 'log_pendaftaran_id', 'id')->select('status');
    }

    public function logFarmasi()
    {
        return $this->belongsTo('App\LogFarmasi', 'id', 'log_pendaftaran_id');
    }

    public function logResep()
    {
        return $this->belongsTo('App\LogResep', 'id', 'log_pendaftaran_id');
    }

    public function logBilling()
    {
        return $this->belongsTo('App\LogBilling', 'id', 'log_pendaftaran_id');
    }

    public function logBillingBayar()
    {
        return $this->hasMany('App\LogBillingBayar', 'log_pendaftaran_id', 'id');
    }

    public function logTindakanOne()
    {
        return $this->hasOne('App\LogTindakan', 'log_pendaftaran_id', 'id');
    }

    public function logTindakan()
    {
        return $this->hasMany('App\LogTindakan', 'log_pendaftaran_id', 'id')
            ->orderBy('id');
    }

    public function getTanggalAttribute()
    {
        return Carbon::parse($this->datetime)->locale('id')->isoFormat('Do MMMM YYYY');
    }

    public function logRekamMedis()
    {
        return $this->hasMany('App\LogRekamMedis', 'log_pendaftaran_id', 'id')->orderBy('id', 'asc');
    }

    public function faskesEksternal()
    {
        return $this->belongsTo('App\MasterFaskesEksternal', 'faskes_eksternal_id', 'id');
    }

    public function dokterEksternal()
    {
        return $this->belongsTo('App\MasterDokterEksternal', 'dokter_eksternal_id', 'id');
    }

    public function logKontrol()
    {
        return $this->hasOne('App\LogKontrol', 'log_pendaftaran_id', 'id')->orderBy('id', 'asc');
    }

    public function icd10()
    {
        return $this->hasMany('App\LogIcd10', 'log_pendaftaran_id', 'id')
            ->where('is_operasi', false);
    }

    public function icd9()
    {
        return $this->hasMany('App\LogIcd9', 'log_pendaftaran_id', 'id')
            ->where('is_operasi', false);
    }

    public function icd10Operasi()
    {
        return $this->hasMany('App\LogIcd10', 'log_pendaftaran_id', 'id')
            ->where('is_operasi', true);
    }

    public function icd9Operasi()
    {
        return $this->hasMany('App\LogIcd9', 'log_pendaftaran_id', 'id')
            ->where('is_operasi', true);
    }

    function logSatuSehat() {
        return $this->belongsTo('App\SatuSehat', 'uuid_satusehat', 'uuid');
    }

    function logResponBundleSatuSehat() {
        return $this->belongsTo('App\LogResponBundleSatuSehat', 'id', 'log_pendaftaran_id');
    }

    function bpjsSep() {
        return $this->belongsTo('App\BpjsSep', 'id', 'log_pendaftaran_id');
    }

    function logDetail() {
        switch ($this->instalasi_id) {
            case 1:
                return $this->hasOne('App\LogIgd', 'log_pendaftaran_id', 'id');
                break;

            case 2:
                return $this->hasOne('App\LogSpesialis', 'log_pendaftaran_id', 'id');
                break;

            case 3:
                return $this->hasOne('App\LogRekamMedis', 'log_pendaftaran_id', 'id')
                    ->where('tipe', LogType::RAWAT_INAP);
                break;

            case 4:
                return $this->hasOne('App\LogKlinikIntegrasi', 'log_pendaftaran_id', 'id');
                break;

            case 5:
                return $this->hasOne('App\LogRadiologi', 'log_pendaftaran_id', 'id');
                break;

            case 6:
                return $this->hasOne('App\LogRekamMedis', 'log_pendaftaran_id', 'id');
                break;

            default:
                return array();
                break;
        }
    }
}
