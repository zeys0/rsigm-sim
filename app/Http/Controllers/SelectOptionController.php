<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Repositories\KaryawanRepository;
use App\Repositories\MahasiswaRepository;
use App\Repositories\PasienRepository;

use App\Http\Responses\SelectOptionResponse;

use App\Karyawan;
use App\MasterPasienLuar;
use App\Pasien;
use App\PasienSimLama;
use DB;

class SelectOptionController extends Controller
{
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

    public function dataPasienSimLama(Request $request, PasienRepository $pasienRepository)
    {
        $dataPasienLama = $pasienRepository->getPasienSimLama($request->q, $request->page);
        
        return new SelectOptionResponse($dataPasienLama);
    }

    public function getDetailPasienLama(Request $request)
    {
        $pasienLama = PasienSimLama::where('id', '=', $request->id)->first();
        return response()->json($pasienLama);
    }

    public function dataPasienLuarSelectOption(Request $request)
    {
        $pasienLuar = Pasien::where(DB::raw('UPPER(nama)'), 'like', '%' . strtoupper($request->q) . '%')
            ->where('pasien_type', '=', 'pasien_luar')
            ->limit($request->page)
            ->get();
        return new SelectOptionResponse($pasienLuar);
    }

    public function dataDetailPasienLuar(Request $request)
    {
        $dataDetailPasienLuar = Pasien::where('id', '=', $request->id)->first();
        return response()->json($dataDetailPasienLuar);
    }

}
