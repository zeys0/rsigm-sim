<?php

namespace App\Http\Controllers\Antrian;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\LogSpesialisRepository;
use App\Services\DatatableService;

class PoliBedahMulutController extends Controller
{
    public function index()
    {
        return view('pages.spesialis.polibedahmulut_list');
    }

    public function list(Request $request, DatatableService $datatableService, LogSpesialisRepository $logSpesialisRepository)
    {
        $poli = 'Poli Bedah Mulut';

        if (isset($request->status_finalisasi)) {
            $data = $logSpesialisRepository->getByDateWithStatus($request->tanggal_awal, $request->tanggal_akhir, $poli, $request->status_finalisasi);
        } else {
            $data = $logSpesialisRepository->getByDate($request->tanggal_awal, $request->tanggal_akhir, $poli);
        }
        return $datatableService->logTransaction(
            $data,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }
}
