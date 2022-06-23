<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BpjsRujukan extends Model
{
    protected $table = 'bpjs_rujukan';

    protected $fillable = [
        'log_pendaftaran_id',
        'noRujukan',
        'noSep',
        'namaPeserta',
        'noKartuPeserta',
        'noMrPeserta',
        'tglRujukan',
        'tglRencanaKunjungan',
        'tglBerlakuKunjungan',
        'kodeTujuanRujukan',
        'namaTujuanRujukan',
        'kodePoliTujuan',
        'namaPoliTujuan',
        'kodeDiagnosa',
        'namaDiagnosa',
        'response',
        'status'
    ];

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function bpjsSep()
    {
        return $this->belongsTo('App\BpjsSep', 'noSep', 'noSep');
    }
}


