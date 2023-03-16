<?php

namespace App\Http\Controllers;

use App\MasterDiagnosa;
use App\MasterTindakan;
use App\Repositories\RekapitulasiRepository;
use Illuminate\Http\Request;
use Datatables;

class RekapitulasiController extends Controller
{
    public function pasien() {
        $data['diagnosa'] = MasterDiagnosa::select("*")
            ->orderBy("diagnosa", "asc")
            ->get();
        $data['terapi'] = MasterTindakan::select("*")
            ->orderBy("tindakan", "asc")
            ->get();
        return view('pages.rekapitulasi.pasien', $data);
    }

    public function dataRekapPasien( Request $request, RekapitulasiRepository $rekapitulasiRepository) {
        $tanggal_awal = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir = date('Y-m-d', strtotime($request->tanggal_akhir));
        $minimal_umur = $request->minimal_umur;
        $maksimal_umur = $request->maksimal_umur;
        $gender = $request->gender;
        $diagnosa = $request->diagnosa;
        $terapi = $request->terapi;

        $data = $rekapitulasiRepository->pasienWithFilter(
            $tanggal_awal,
            $tanggal_akhir,
            $minimal_umur,
            $maksimal_umur,
            $gender,
            $diagnosa,
            $terapi
        );

        return Datatables::of($data)
            ->addIndexColumn()
            ->make(true);
    }

    public function omset() {

        return view('pages.rekapitulasi.omset');
    }

    public function dataOmset(Request $request, RekapitulasiRepository $rekapitulasiRepository) {
        $tanggal_awal = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir = date('Y-m-d', strtotime($request->tanggal_akhir));

        $data = $rekapitulasiRepository->omset($tanggal_awal, $tanggal_akhir);

        return Datatables::of($data)
            ->addColumn(
                'omset',
                function ($data) {
                    return "Rp " . number_format($data->omset, 0, ', ', '.');
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function penangananTerbanyak() {

        return view('pages.rekapitulasi.penangananTerbanyak');
    }

    public function dataPenangananTerbanyak(Request $request, RekapitulasiRepository $rekapitulasiRepository) {
        $tanggal_awal = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir = date('Y-m-d', strtotime($request->tanggal_akhir));
        $limit = 10;

        $data = $rekapitulasiRepository->penangananTerbanyak($tanggal_awal, $tanggal_akhir, $limit);

        return Datatables::of($data)
            ->addIndexColumn()
            ->make(true);
    }
}
