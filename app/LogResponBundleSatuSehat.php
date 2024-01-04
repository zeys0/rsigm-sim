<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogResponBundleSatuSehat extends Model
{
    protected $table = 'log_respon_bundle_satu_sehat';

    protected $fillable = [
        'log_pendaftaran_id',
        'pasien_id',
        'postbody',
        'response_bundle',
        'status_post',
        'url'
    ];

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function pasien()
    {
        return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    }

}
