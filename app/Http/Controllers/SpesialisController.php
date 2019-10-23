<?php

namespace App\Http\Controllers;

use App\Http\Responses\SpesialisFormResponse;
use App\Repositories\LogSpesialisRepository;
use App\Repositories\RiwayatPasienRepository;
use App\Services\DatatableService;
use Illuminate\Http\Request;
use Image;

class SpesialisController extends Controller
{
    public function index()
    {
        return view('pages.spesialis.spesialis_list');
    }

    public function list(Request $request, DatatableService $datatableService, LogSpesialisRepository $logSpesialisRepository)
    {
        $data = $logSpesialisRepository->getInRange($request->tanggal_awal, $request->tanggal_akhir);
        return $datatableService->logTransaction($data, function ($datum) {
            return url('/pendaftaran/'.$datum->log_pendaftaran_id);
        });
    }

    public function show($id, LogSpesialisRepository $logSpesialisRepository, RiwayatPasienRepository $riwayatPasienRepository)
    {
        $spesialis = $logSpesialisRepository->get($id);

        return new SpesialisFormResponse(
            $spesialis,
            $riwayatPasienRepository->get('Spesialis', $id),
        );
    }

    /**
     * Update data spesialis.
     *
     * @param \Illuminate\Http\Request $request
     * @param int                      $id
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id, LogSpesialisRepository $logSpesialisRepository)
    {
        
    }
}
