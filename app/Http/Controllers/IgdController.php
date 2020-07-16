<?php

namespace App\Http\Controllers;

use App\Repositories\LogIgdRepository;
use App\Repositories\KaryawanRepository;
use App\Repositories\MahasiswaRepository;
use App\Repositories\PasienRepository;
use App\Repositories\RiwayatPasienRepository;
use App\Services\DatatableService;
use Illuminate\Http\Request;
use App\Http\Responses\SelectOptionResponse;
use App\Http\Responses\IgdFormResponse;
use App\Karyawan;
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

    public function show(Request $request, LogIgdRepository $logIgdRepository, RiwayatPasienRepository $riwayatPasienRepository)
    {
        return new IgdFormResponse(
            $logIgdRepository->get($request->id),
            $riwayatPasienRepository->get('IGD', $request->id)
        );
    }

    public function getLogIgd(Request $request, LogIgdRepository $igdRepository, DatatableService $datatableService)
    {
        if ($request->status_finalisasi == "All") {
            $logIgdList = $igdRepository->getByDate();
        } else {
            $logIgdList = $igdRepository->getByDateWithStatus($request->status_finalisasi);
        }
        return $datatableService->logTransaction(
            $logIgdList,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id); 
            }
        );
    }

    public function update(Request $request, IgdService $igdService)
    {
        return $igdService->update($request);
    }

    public function dataDetailPasien(Request $request)
    {
        $dataDetailPasien = Pasien::where('id', '=', $request->id)->first();

        return response()->json($dataDetailPasien);
    }

    public function dataDetailDokter(Request $request)
    {
        $dataDetailDokter = Karyawan::findOrFail($request->id);

        return response()->json($dataDetailDokter);
    }

    public function dataDetailMahasiswa(Request $request)
    {
        $dataDetailMahasiswa = Karyawan::findOrFail($request->id);

        return response()->json($dataDetailMahasiswa);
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

    public function dataMahasiswaSelectOption(Request $request, MahasiswaRepository $mahasiswaRepository)
    {
        $dataMahasiswaSelectOption = $mahasiswaRepository->getMahasiswaByName($request->q, $request->page);

        return new SelectOptionResponse($dataMahasiswaSelectOption);
    }

    public function getLogReport(Request $request, LogIgdRepository $igdRepository, DatatableService $datatableService)
    {
        $logIgdList = $igdRepository->getInRangeWithDokterAndPasien($request->tanggal_awal, $request->tanggal_akhir, $request->pasien_id, $request->status_finalisasi);

        return $datatableService->logTransaction(
            $logIgdList,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    } 

    public function report()
    {
        $dokterList = Karyawan::where('tipe', '=', 'Dokter')->get();
        $pasienListId = logIgd::distinct()->get('pasien_id');
        $pasienList = Pasien::whereIn('id', $pasienListId)->get();
        return view('pages.igd.report_igd', compact('dokterList', 'pasienList'));
    }
}
