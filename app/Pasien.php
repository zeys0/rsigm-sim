<?php

namespace App;

use App\Http\Traits\BlameableTraits;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pasien extends Model
{
    use BlameableTraits;

    protected $connection   = 'mysql';
    protected $table        = 'pasien';
    protected $softDelete   = true;

    protected $fillable = [
        'id',
        'pasien_jenis_id',
        'pasien_type',
        'nomor_rm',
        'nama',
        'alamat',
        'agama',
        'golongan_darah',
        'tanggal_lahir',
        'kelamin',
        'status_pernikahan',
        'pekerjaan',
        'telp',
        'ktp',
        'sim',
        'passport',
        'no_bpjs',
        'alergi',
        'pendidikan_id',
        'pekerjaan_id',
        'kelurahan_id',
        'kelurahan_nama',
        'kecamatan_id',
        'kecamatan_nama',
        'kota_id',
        'kota_nama',
        'provinsi_id',
        'provinsi_nama',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'old_id',
        'ras_id'
    ];

    protected $hidden = [
        'updated_at',
        'deleted_at',
    ];

    public function logPendaftaran()
    {
        return $this->hasMany('App\LogPendaftaran', 'pasien_id', 'id');
    }

    public function logPendaftaranToday()
    {
        return $this->hasMany('App\LogPendaftaranTemp', 'pasien_id', 'id')
            ->where(DB::raw('LEFT(datetime, 10)'), '=', date('Y-m-d'))
            ->where('nomor_rm', '<>', '');
    }

    public function pasien_pendidikan()
    {
        return $this->belongsTo('App\PasienPendidikan', 'pendidikan_id', 'id');
    }

    public function pasien_pekerjaan()
    {
        return $this->belongsTo('App\PasienPekerjaan', 'pekerjaan_id', 'id');
    }

    public function wilayah_kelurahan()
    {
        return $this->belongsTo('App\WilayahKelurahan', 'kelurahan_id', 'id');
    }

    public function wilayah_kecamatan()
    {
        return $this->belongsTo('App\WilayahKecamatan', 'kecamatan_id', 'id');
    }

    public function wilayah_kota()
    {
        return $this->belongsTo('App\WilayahKota', 'kota_id', 'id');
    }

    public function wilayah_provinsi()
    {
        return $this->belongsTo('App\WilayahProvinsi', 'provinsi_id', 'id');
    }

    public function ras()
    {
        return $this->belongsTo('App\MasterRas', 'ras_id', 'id');
    }

    public function pasien_jenis()
    {
        return $this->belongsTo('App\PasienJenis', 'pasien_jenis_id', 'id');
    }
}
