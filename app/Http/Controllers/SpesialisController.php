<?php

namespace App\Http\Controllers;

use App\Http\Responses\SpesialisFormResponse;
use App\Repositories\RiwayatPasienRepository;
use App\Repositories\LogSpesialisRepository;
use App\Services\DatatableService;
use App\Services\SpesialisService;
use Illuminate\Http\Request;

class SpesialisController extends Controller
{
    public function index()
    {
        return view('pages.spesialis.spesialis_list');
    }

    public function list(Request $request, DatatableService $datatableService, LogSpesialisRepository $logSpesialisRepository)
    {
        $data = $logSpesialisRepository->getInRange($request->tanggal_awal, $request->tanggal_akhir);
        return $datatableService->logTransaction(
            $data, 
            function ($datum) {
                return url('/pendaftaran/'.$datum->log_pendaftaran_id);
            }
        );
    }

    public function show($id, LogSpesialisRepository $logSpesialisRepository, RiwayatPasienRepository $riwayatPasienRepository)
    {
        $spesialis = $logSpesialisRepository->get($id);

        return new SpesialisFormResponse(
            $spesialis,
            $riwayatPasienRepository->get('Spesialis', $id)
        );
    }

    /**
     * Update data spesialis.
     *
     * @param Request $request
     * @param SpesialisService $spesialisService
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, SpesialisService $spesialisService)
    {
        $spesialisService->update($request);
        $response = array(
            'status' => true,
            'message' => 'Update data sukses.',
            'note' => ''
        );
        return response()->json($response);
    }
}
