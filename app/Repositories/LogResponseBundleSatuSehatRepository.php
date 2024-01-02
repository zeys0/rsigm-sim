<?php

namespace App\Repositories;

use App\LogResponBundleSatuSehat;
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

    public function getDataLog(Request $request)
    {
        $awal = date('Y-m-d', strtotime($request->tanggal_awal));
        $akhir = date('Y-m-d', strtotime($request->tanggal_akhir));
        return LogResponBundleSatuSehat::where('log_respon_bundle_satu_sehat.created_at', '>=', $awal)
            ->where('log_respon_bundle_satu_sehat.created_at', '<=', $akhir)
            ->where('log_respon_bundle_satu_sehat.status_post', 'like', '%' . $request->status . '%')
            ->with('pendaftaran:id,nomor_pendaftaran')
            ->with('pasien:id,nama,nomor_rm,alamat');
    }
}
