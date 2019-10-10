<?php

namespace App\Http\Controllers;

use App\Repositories\LogIgdRepository;
use App\Repositories\KaryawanRepository;
use App\Repositories\PasienRepository;
use Illuminate\Http\Request;
use App\Http\Responses\SelectOptionResponse;
use App\Http\Responses\IgdFormResponse;
use App\Services\IgdService;
use App\Pasien;
use App\LogIgd;

class IgdController extends Controller
{
    public function index()
    {
        $data['app'] = $this->app;

        return view('pages.igd.transaction_igd', $data);
    }

    public function show(Request $request, LogIgdRepository $logIgdRepository)
    {
        $igd = $logIgdRepository->get($request->id);

        return new IgdFormResponse($igd);
    }

    public function getLogIgd(Request $request, LogIgdRepository $igdRepository, IgdService $igdService)
    {
        $logIgdList = $igdRepository->getInRange($request->tanggal_awal, $request->tanggal_akhir);

        return $igdService->datatableLogIgd($logIgdList);
    }

    public function update(Request $request, IgdService $igdService)
    {
        $response = $igdService->updateLogIgd($request);

        return redirect('igd')->with('info', $response);
    }

    public function dataDetailPasien(Request $request)
    {
        $dataDetailPasien = Pasien::where('id', '=', $request->id)->first();

        return response()->json($dataDetailPasien);
    }

    public function dataPasienSelectOption(Request $request, PasienRepository $pasienRepository)
    {
        $dataPasienSelectOption = $pasienRepository->getPasienByName($request->q, $request->page);

        return new SelectOptionResponse($dataPasienSelectOption);
    }

    public function dataDokterSelectOption(Request $request, KaryawanRepository $karyawanRepository)
    {
        $dataDokterSelectOption = $karyawanRepository->getDokterByName($request->q, $request->page);

        return new SelectOptionResponse($dataDokterSelectOption);
    }
}
