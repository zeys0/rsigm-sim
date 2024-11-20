<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogRujukanInternal extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'log_rujukan_internal';

    protected $fillable = [
        'id',
        'pasien_id',
        'riwayat_pasien_asal_id',
        'riwayat_pasien_tujuan_id',
        'dokter_perujuk',
        'dokter_kondultan',
        'user_id',
        'status_rujukan',
        'keperluan_rujukan',
        'anamnesa_rujukan',
        'intruksi_rujukan',
        'jawaban_konsultasi',
    ];

    public function pasien()
    {
        return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    }

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function dokterPerujuk()
    {
        return $this->belongsTo('App\Karyawan', 'dokter_perujuk', 'id');
    }

    public function dokterKondultan()
    {
        return $this->belongsTo('App\Karyawan', 'dokter_kondultan', 'id');
    }

    public function rujukanDari()
    {
        return $this->belongsTo('App\Rujukan', 'riwayat_pasien_asal_id', 'riwayat_pasien_asal_id');
    }

    public function rujukanKe()
    {
        return $this->belongsTo('App\Rujukan', 'riwayat_pasien_tujuan_id', 'riwayat_pasien_rujukan_id');
    }
}
