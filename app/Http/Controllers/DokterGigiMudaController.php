<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\RiwayatPasien;
use App\LogTindakan;
use App\User;
use Yajra\DataTables\DataTables;

class DokterGigiMudaController extends Controller
{
    /**
     * Halaman index dgm
     * 
     * @return view
     */
    public function index()
    {
        $dataPasien = RiwayatPasien::where('deleted_at', '=', null)->where('log_type', '=', 'Billing')->with(['pasien', 'pendaftaran'])->orderBy('id', 'desc')->limit(5)->get();
        return view('pages.mahasiswa.index_dgm', compact('dataPasien'));
    }

    /**
     * Halaman profil dgm
     * 
     * @return view
     */
    public function profil()
    {
        $data = User::where('id', '=', Auth()->user()->id)->first();
        return view('pages.mahasiswa.profil_dgm', compact('data'));
    }

    /**
     * Halaman history transaksi dgm
     * 
     * @return view
     */
    public function riwayatTransaksi()
    {
        return view('pages.mahasiswa.riwayat_transaksi_dgm');
    }

    /**
     * Halaman data pasien dgm
     * 
     * @return view
     */
    public function dataPasien()
    {
        return view('pages.mahasiswa.data_pasien_dgm');
    }

    /**
     * Update profil
     * 
     * @param $request menerima request data
     * 
     * @return mixed
     */
    public function updateProfil(Request $request)
    {
        $request->validate(
            [
                'no_mhs' => 'required',
                'nama_mhs' => 'required',
                'alamat_mhs' => 'required',
                'telepon_mhs' => 'required',
                'email_mhs' => 'required|email',
            ]
        );

        $update = User::where('id', '=', Auth()->user()->id)->update(
            [
                'username' => $request->no_mhs,
                'name' => $request->nama_mhs,
                'email' => $request->email_mhs,
            ]
        );

        if ($update) {
            $response = [
                'status' => true,
                'message' => 'Data berhasil diedit'
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Data gagal diedit'
            ];
        }

        return response()->json($response);
    }

    /**
     * Fungsi get data pasien
     * 
     * @param $request menerima data
     * 
     * @return Datatable
     */
    public function getDataPasien(Request $request)
    {
        if ($request->ajax()) {
            $dataPasien = LogTindakan::where('deleted_at', '=', null)->with(['pasien', 'tenaga_medis'])->get();
            return DataTables::of($dataPasien)
                ->addColumn(
                    'action',
                    function ($dataPasien) {
                        return '';
                    }
                )
                ->addColumn(
                    'nomor_pendaftaran',
                    function ($dataPasien) {
                        return '';
                    }
                )
                ->addColumn(
                    'datetime',
                    function ($dataPasien) {
                        return '';
                    }
                )
                ->addColumn(
                    'diagnosa',
                    function ($dataPasien) {
                        return '';
                    }
                )
                ->addIndexColumn()
                ->rawColumns(['action', 'nomor_pendaftaran', 'datetime', 'diagnosa'])
                ->make(true);
        }
    }

    /**
     * Halaman riwayat transaksi
     * 
     * @param $request menerima data
     * 
     * @return datatable
     */
    public function getHistoryTransaction(Request $request)
    {
        if ($request->ajax()) {
            $dataTransaksi = LogTindakan::where('deleted_at', '=', null)->with(['pasien', 'tenaga_medis'])->get();
            return DataTables::of($dataTransaksi)
                ->addColumn(
                    'tanggal',
                    function () {
                        return '';
                    }
                )
                ->addColumn(
                    'keterangan',
                    function () {
                        return '';
                    }
                )
                ->addColumn(
                    'total',
                    function () {
                        return '';
                    }
                )
                ->addColumn(
                    'saldo',
                    function () {
                        return '';
                    }
                )
                ->addIndexColumn()
                ->rawColumns(['tanggal', 'keterangan', 'total', 'saldo'])
                ->make(true);
        }
    }
}
