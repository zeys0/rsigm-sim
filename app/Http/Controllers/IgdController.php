<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Responses\SelectOptionResponse;
use App\Http\Responses\IgdFormResponse;
use App\Services\IgdService;
use App\Pasien;
use App\LogIgd;

class IgdController extends Controller
{
    protected $igdService;

    public function __construct(IgdService $igdService)
    {
        parent::__construct();
        $this->igdService = $igdService;
    }

    public function index()
    {
        $data['app'] = $this->app;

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
        $dataDokterSelectOption = $this->igdService->getDokterByName($request);

        return new SelectOptionResponse($dataDokterSelectOption);
    }
}
