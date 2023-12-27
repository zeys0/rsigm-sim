<?php

namespace App\Repositories;

use App\LogResponBundleSatuSehat;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class LogResponseBundleSatuSehatRepository
{
    public function createLogResponse(
        $logPendaftaranId,
        $pasienId,
        $postbody,
        $responseBundle,
        $status,
        $url
    )
    {
        return LogResponBundleSatuSehat::create(
            [
                'log_pendaftaran_id' => $logPendaftaranId,
                'pasien_id' => $pasienId,
                'postbody' => $postbody,
                'response_bundle' => $responseBundle,
                'status_post' => $status,
                'url' => $url
            ]
        );
    }

    public function getDataLog()
    {
        return LogResponBundleSatuSehat::with('pasien')
        ->with('pendaftaran:id,nomor_pendaftaran');
    }
}
