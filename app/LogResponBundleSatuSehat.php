<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogResponBundleSatuSehat extends Model
{
    protected $table = 'log_respon_bundle_satu_sehat';

    protected $fillable = [
        'log_pendaftaran_id',
        'response_bundle',
        'status_post'
    ];
}
