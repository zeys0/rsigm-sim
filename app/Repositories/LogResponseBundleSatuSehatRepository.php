<?php

namespace App\Repositories;

use App\LogResponBundleSatuSehat;
use App\SatuSehat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    public function getDataLog(Request $request)
    {
        $awal  = $request->filled('tanggal_awal')  ? date('Y-m-d', strtotime($request->tanggal_awal))  : date('Y-m-d');
        $akhir = $request->filled('tanggal_akhir') ? date('Y-m-d', strtotime($request->tanggal_akhir)) : date('Y-m-d');
        $query = SatuSehat::select('log_satu_sehat.*', 'log_pendaftaran.nomor_pendaftaran as nomor_pendaftaran', 'pasien.nomor_rm as nomor_rm')
            ->leftJoin('log_pendaftaran', 'log_satu_sehat.uuid', '=', 'log_pendaftaran.uuid_satusehat')
            ->leftJoin('pasien', 'log_pendaftaran.pasien_id', '=', 'pasien.id')
            ->whereNull('log_pendaftaran.deleted_at')
            ->whereDate('log_satu_sehat.created_at', '>=', $awal)
            ->whereDate('log_satu_sehat.created_at', '<=', $akhir)
            ->with('logPendaftaran.logResponBundleSatuSehat');

        if (!empty($request->status)) {
            $query->where('log_satu_sehat.status', $request->status);
        }

        return $query;

    }
}
