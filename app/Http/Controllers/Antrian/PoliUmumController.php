<?php

namespace App\Http\Controllers\Antrian;

use App\Karyawan;
use App\LogSpesialis;
use App\Pasien;
use App\Services\DatatableService;
use App\Repositories\LogSpesialisRepository;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PoliUmumController extends Controller
{
    /**
     * Menampilkan halaman dan data poli umum
     * 
     * @return mixed
     */
    public function index()
    {
        return view('pages.spesialis.poliumum_list');
    }

    /**
     * Menampilkan list data poli umum
     * 
     * @param Request                $request                menerima request data
     * @param DatatableService       $datatableService       konfirgurasi datatable
     * @param LogSpesialisRepository $logSpesialisRepository request ke database
     * 
     * @return mixed
     */
    public function list(Request $request, DatatableService $datatableService, LogSpesialisRepository $logSpesialisRepository)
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

    /**
     * Fungsi untuk menampilkan data report
     * 
     * @param Request                $request                menerima request data
     * @param LogSpesialisRepository $logSpesialisRepository memproses data database
     * @param DatatableService       $datatableService       Memproses datatable
     * 
     * @return mixed
     */
    public function getLogReport(Request $request, LogSpesialisRepository $logSpesialisRepository, DatatableService $datatableService)
    {
        $logPoliUmumList = $logSpesialisRepository->getInRangeWithDokterAndPasien($request->tanggal_awal, $request->tanggal_akhir, $request->pasien_id, $request->status_finalisasi, 3);
        return $datatableService->logTransaction(
            $logPoliUmumList,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    /**
     * Fungsi view laporan poli-umum
     *  
     * @return mixed
     */
    public function report()
    {
        return view('pages.spesialis.poliumum_report');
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
}
