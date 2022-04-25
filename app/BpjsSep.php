<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BpjsSep extends Model
{
    protected $table = 'bpjs_sep';

    protected $fillable = [
        'log_pendaftaran_id',
        'noSep',
        'tglSep',
        'jnsPelayanan',
        'kelasRawat',
        'diagnosa',
        'noRujukan',
        'poli',
        'poliEksekutif',
        'catatan',
        'noKartu',
        'nama',
        'tglLahir',
        'noMr',
        'kelamin',
        'jnsPeserta',
        'hakKelas',
        'asuransi',
        'response',
        'status'
    ];

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function bpjsRencanaKontrol()
    {
        return $this->hasMany('App\BpjsRencanaKontrol', 'log_pendaftaran_id', 'log_pendaftaran_id')
            ->where('status', 'Aktif');
    }

    public function bpjsRujukan()
    {
        return $this->hasMany('App\BpjsRujukan', 'log_pendaftaran_id', 'log_pendaftaran_id')
            ->where('status', 'Aktif');
    }
}
