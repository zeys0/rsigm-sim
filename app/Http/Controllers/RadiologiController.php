<?php


namespace App\Http\Controllers;

use App\Http\Responses\RadiologiFormResponse;
use App\LogRadiologi;
use App\Repositories\LogRadiologiRepository;
use App\Services\DatatableService;
use Illuminate\Http\Request;

use DB;

class RadiologiController extends Controller
{
    public function index()
    {
        return view('pages.radiologi.transaction_radiologi');
    }

    public function list(Request $request, DatatableService $datatableService)
    {
        $data = LogRadiologi::where(
            DB::raw('LEFT(`log_radiologi`.`datetime`, 10)'),
            '>=',
            date(
                'Y-m-d',
                strtotime($request->tanggal_awal)
            )
        )
        ->where(
            DB::raw('LEFT(`log_radiologi`.`datetime`, 10)'),
            '<=',
            date(
                'Y-m-d',
                strtotime($request->tanggal_akhir)
            )
        )
        ->with('pasien')
        ->with('pendaftaran:id,nomor_pendaftaran');

        return $datatableService->logTransaction($data, function($datum) {
            return url('/pendaftaran/'.$datum->log_pendaftaran_id);
        });
    }

    public function show($id, LogRadiologiRepository $logRadiologiRepository)
    {
        $radiologi = $logRadiologiRepository->get($id);

        return new RadiologiFormResponse($radiologi);
    }
}
