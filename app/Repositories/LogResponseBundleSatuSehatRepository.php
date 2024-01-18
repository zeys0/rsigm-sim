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
        $awal = date('Y-m-d', strtotime($request->tanggal_awal));
        $akhir = date('Y-m-d', strtotime($request->tanggal_akhir));
        // return LogResponBundleSatuSehat::where(DB::raw('LEFT(log_respon_bundle_satu_sehat.created_at, 10)'), '>=', $awal)
        //     ->where(DB::raw('LEFT(log_respon_bundle_satu_sehat.created_at, 10)'), '<=', $akhir)
        //     ->where('log_respon_bundle_satu_sehat.status_post', 'like', '%' . $request->status . '%')
        //     ->with('pendaftaran:id,nomor_pendaftaran')
        //     ->with('pasien:id,nama,nomor_rm,alamat')
        //     ->with('pendaftaran.logSatuSehat');

        return SatuSehat::where(DB::raw('LEFT(created_at, 10)'), '>=', $awal)
            ->where(DB::raw('LEFT(created_at, 10)'), '<=', $akhir)
            ->where('waktu_pulang', '!=', null)
            ->with('logPendaftaran.logResponBundleSatuSehat')
            ->with('logPendaftaran.pasien');
    }
}
