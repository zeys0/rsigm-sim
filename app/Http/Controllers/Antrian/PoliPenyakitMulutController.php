<?php

namespace App\Http\Controllers\Antrian;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\LogSpesialisRepository;
use App\Services\DatatableService;
use App\LogSpesialis;
use App\Pasien;
use App\Karyawan;

class PoliPenyakitMulutController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    { 
        return view('pages.spesialis.polipenyakitmulut_list');
    }

    public function report()
    {
        $pasienId   = LogSpesialis::distinct()->where('unit_id', "15")->get('pasien_id');
        $dokterId   = LogSpesialis::distinct()->where('unit_id', "15")->get('dokter_id');
        $pasienList = Pasien::whereIn('id', $pasienId)->get();
        $dokterList = Karyawan::whereIn('id', $dokterId)->get();

        return view('pages.spesialis.report_poli_penyakit_mulut', compact('dokterList', 'pasienList'));
    }

    public function listAntrian(Request $request, DatatableService $datatableService, LogSpesialisRepository $logSpesialisRepository)
    {
        if (isset($request->status_finalisasi)) {
            $data = $logSpesialisRepository->getByDateWithStatus($request->status_finalisasi, $request->unit_id);
        } else {
            $data = $logSpesialisRepository->getByDate($request->unit_id);
        }
        return $datatableService->logTransaction(
            $data,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    public function list(Request $request, DatatableService $datatableService, LogSpesialisRepository $logSpesialisRepository)
    {
        if ($request->status_finalisasi == "All" && $request->filter_dokter == "semua" && $request->filter_pasien == "semua" ) {
            $data = $logSpesialisRepository->getInRange($request->tanggal_awal, $request->tanggal_akhir, $request->unit_id);
        } else if ($request->status_finalisasi == "All") {
            $data = $logSpesialisRepository->getInRangeWithStatus($request->tanggal_awal, $request->tanggal_akhir, $request->filter_dokter, $request->filter_pasien, $request->unit_id);
        }
        return $datatableService->logTransaction(
            $data,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }
}
