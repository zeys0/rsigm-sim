<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Responses\SelectOptionResponse;

use App\Http\Responses\IgdFormResponse;
use App\Services\IgdService;
use App\Pasien;
use App\LogIgd;
use App\Karyawan;

use DB;

class IgdController extends Controller
{
    private $igdService;

    public function __construct(IgdService $igdService)
    {
        $this->app    = array(
            'title'         =>  'RSIGM Sultan Agung',
            'description'   =>  'RSIGM Sultan Agung',
            'keywords'      =>  'RSIGM Sultan Agung',
            'author'        =>  'RSIGM Sultan Agung'
        );
        $this->igdService = $igdService;
    }

    public function index()
    {
        $data['app']    = $this->app;
        return view('pages.igd.transaction_igd', $data);
    }

    public function formIgd(Request $request)
    {
        $igd = LogIgd::where('id', '=', $request->id)->first();
        return new IgdFormResponse($igd);
    }

    public function getLogIgd(Request $request)
    {
        $logIgdList = $this->igdService->getLogIgdInRange($request->tanggal_awal, $request->tanggal_akhir);
        return $this->igdService->datatableLogIgd($logIgdList);
    }

    public function createLogIgd($pendaftaranId, $igdType, $userId, $pasienId, $keluhan)
    {
        $response = $this->igdService->createLogIgd($pendaftaranId, $igdType, $userId, $pasienId, $keluhan);
        return redirect('igd')->with('info', $response);
    }

    public function updateLogIgd(Request $request)
    {
        $response = $this->igdService->updateLogIgd($request);
        return redirect('igd')->with('info', $response);
    }

    public function dataDetailPasien(Request $request)
    {
        $dataDetailPasien = Pasien::where('id', '=', $request->id)->first();
        return response()->json($dataDetailPasien);
    }

    public function dataPasienSelectOption(Request $request)
    {
        $dataPasienSelectOption = $this->igdService->getPasienByName($request);
        return new SelectOptionResponse($dataPasienSelectOption);
    }

    public function dataDokterSelectOption(Request $request)
    {
        $dataDokterSelectOption = $this->igdService->getPasienByName($request);
        return new SelectOptionResponse($dataDokterSelectOption);
    }
}
