<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogOralScreening extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $table = 'log_oral_screening';

    protected $fillable = [
        'id',
        'log_pendaftaran_id',
        'tipe_pasien',
        'datetime',
        'user_id',
        'dokter_id',
        'pasien_id',
        'information',
        'status',
    ];

    public function pasien()
    {
        return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    }

    public function dokter()
    {
        return $this->belongsTo('App\Karyawan', 'dokter_id', 'id');
    }

    public function riwayat_pasien()
    {
        return $this->belongsTo('App\RiwayatPasien', 'id', 'log_id')->where('log_table', '=', 'log_oral_screening');
    }

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function odontogram()
    {
        return $this->belongsTo('App\LogOdontogram', 'id', 'log_id')
            ->where('log_type', '=', 'Oral Screening')
            ->where('keterangan', '=', 'Odontogram')
            ->orderBy('id', 'DESC');
    }

    public function mukosa()
    {
        return $this->belongsTo('App\LogOdontogram', 'id', 'log_id')
            ->where('log_type', '=', 'Oral Screening')
            ->where('keterangan', '=', 'Mukosa')
            ->orderBy('id', 'DESC');
    }

    public function tindakan()
    {
        return $this->hasMany('App\LogTindakan', 'log_id', 'id')
            ->where('log_type', 'Oral Screening');
    }
}
