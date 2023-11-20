<?php

namespace App\Repositories;

use App\LogResponBundleSatuSehat;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class LogResponseBundleSatuSehatRepository
{
    public function createLogResponse(
        $logPendaftaranId,
        $responseBundle,
        $status
    )
    {
        return LogResponBundleSatuSehat::create(
            [
                'log_pendaftaran_id' => $logPendaftaranId,
                'response_bundle' => $responseBundle,
                'status_post' => $status
            ]
        );
    }
}
