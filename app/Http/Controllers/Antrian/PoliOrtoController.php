<?php

namespace App\Http\Controllers\Antrian;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\LogSpesialisRepository;
use App\Services\DatatableService;

class PoliOrtoController extends Controller
{
    public function index()
    {
        return view('pages.spesialis.poliorto_list');
    }

    public function report()
    {
        return view('pages.spesialis.report_poli_orto');
    }

    public function list(Request $request, DatatableService $datatableService, LogSpesialisRepository $logSpesialisRepository)
    {

        $data = $logSpesialisRepository->getInRangeWithDokterAndPasien($request->tanggal_awal, $request->tanggal_akhir, $request->filter_pasien, $request->status_finalisasi, $request->unit_id);

        return $datatableService->logTransaction(
            $data,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }
}
