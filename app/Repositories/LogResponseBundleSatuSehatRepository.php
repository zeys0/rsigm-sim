<?php

namespace App\Repositories;

use App\LogResponBundleSatuSehat;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class LogResponseBundleSatuSehatRepository
{
    public function createLogResponse(
        $logPendaftaranId,
        $responseBundle
    )
    {
        return LogResponBundleSatuSehat::create(
            [
                'log_pendaftaran_id' => $logPendaftaranId,
                'response_bundle' => $responseBundle
            ]
        );
    }
}
