<?php

namespace App\Http\Controllers;

use App\Http\Responses\RadiologiFormResponse;
use App\RadiologiImage;
use App\Repositories\LogRadiologiRepository;
use App\Repositories\RiwayatPasienRepository;
use App\Services\DatatableService;
use App\Services\RadiologiService;
use Illuminate\Http\Request;

use App\MasterTeknikRadiologi;

class RadiologiController extends Controller
{
    public function index()
    {
        return view('pages.radiologi.antrian_radiologi');
    }

    public function report()
    {
        $teknikRadiologiList = MasterTeknikRadiologi::get();
        return view('pages.radiologi.report_radiologi', compact('teknikRadiologiList'));
    }

    public function listAntrian(Request $request, DatatableService $datatableService, LogRadiologiRepository $logRadiologiRepository)
    {
        if ($request->status_finalisasi == "All") {
            $data = $logRadiologiRepository->getByDate();
        } else {
            $data = $logRadiologiRepository->getByDateWithStatus($request->status_finalisasi);
        }

        return $datatableService->logTransaction(
            $data, 
            function ($datum) {
                return url('/pendaftaran/'.$datum->log_pendaftaran_id);
            }
        );
    }

    public function list(Request $request, DatatableService $datatableService, LogRadiologiRepository $logRadiologiRepository)
    {
        if ($request->status_finalisasi == "All" && $request->jenis_pemeriksaan == "semua") {
            $data = $logRadiologiRepository->getInrange($request->tanggal_awal, $request->tanggal_akhir);
        } else if ($request->status_finalisasi == "All") {
            $data = $logRadiologiRepository->getInRangeWithStatusPemeriksaan($request->tanggal_awal, $request->tanggal_akhir, $request->jenis_pemeriksaan);
        }
        return $datatableService->logTransaction(
            $data, 
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    public function show($id, LogRadiologiRepository $logRadiologiRepository, RiwayatPasienRepository $riwayatPasienRepository)
    {
        //dd($id);
        $radiologi = $logRadiologiRepository->get($id);
        $radiologi_image = $logRadiologiRepository->getImage($id);

        return new RadiologiFormResponse(
            $radiologi,
            $radiologi_image,
            $riwayatPasienRepository->get('Radiologi', $id)
        );
    }

    /**
     * Update Baru Upload Gambar.
     *
     * @param \Illuminate\Http\Request      $request          request 
     * @param App\Services\RadiologiService $radiologiService Get Radiologi Service
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, RadiologiService $radiologiService)
    {
        $radiologiService->update($request);
        
        $response = array(
            'status' => true,
            'message' => 'Update data sukses.',
            'note' => '',
        );

        return response()->json($response);
    }

    public function deleteImage(Request $request)
    {
        $resultDelete = RadiologiImage::where('id', '=', $request->id)->delete();

        if ($resultDelete) {
            $response   = array(
                'status'    => true,
                'message'   => 'Hapus data sukses.'
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Hapus data gagal.'
            );
        }
        return response()->json($response);
    }
}
