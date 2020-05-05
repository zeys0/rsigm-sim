<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\RiwayatPasien;
use App\LogTindakan;
use App\User;
use App\LogDeposit;
use Carbon\Carbon;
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
        $month              = Carbon::now()->format('m');
        $year               = Carbon::now()->format('Y');
        $semester           = $month >= 6 ? 'Ganjil' : 'Genap';
        $dataPasien         = RiwayatPasien::where('deleted_at', '=', null)->where('log_type', '=', 'Billing')->with(['pasien', 'pendaftaran'])->orderBy('id', 'desc')->limit(5)->get();
        $dataPengeluaran    = LogDeposit::where('mahasiswa_id', '=', Auth()->user()->username)->whereMonth('created_at', $month)->whereYear('created_at', $year)->sum('deposit_out');

        if ($semester == 'Genap') {
            for ($indexBulan = 1; $indexBulan <= 6; $indexBulan++) {
                $riwayatPengeluaran[] = LogDeposit::where('mahasiswa_id', '=', Auth()->user()->username)->whereMonth('created_at', $indexBulan)->whereYear('created_at', $year)->sum('deposit_out');
            }
        } else if ($semester == 'Ganjil') {
            for ($indexBulan = 7; $indexBulan <= 12; $indexBulan++) {
                $riwayatPengeluaran[] = LogDeposit::where('mahasiswa_id', '=', Auth()->user()->username)->whereMonth('created_at', $indexBulan)->whereYear('created_at', $year)->sum('deposit_out');
            }
        }

        return view('pages.mahasiswa.index_dgm', compact('dataPasien', 'dataPengeluaran', 'month', 'semester', 'riwayatPengeluaran'));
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
                        $logpendaftaranid = RiwayatPasien::where('log_type', '=', $dataPasien->log_type)
                            ->where('log_id', '=', $dataPasien->log_id)
                            ->where('pasien_id', '=', $dataPasien->pasien_id)
                            ->with('pendaftaran')->first();
                        return '<a href="' . url('pendaftaran/' . $logpendaftaranid['pendaftaran']['id']) . '" class="btn btn-xs btn-round btn-success">
                                    <i class="la flaticon-search-2"></i>
                                </a>';
                    }
                )
                ->addColumn(
                    'nomor_pendaftaran',
                    function ($dataPasien) {
                        $nomor_pendaftaran = RiwayatPasien::where('log_type', '=', $dataPasien->log_type)
                            ->where('log_id', '=', $dataPasien->log_id)
                            ->where('pasien_id', '=', $dataPasien->pasien_id)
                            ->with('pendaftaran')->first();
                        return $nomor_pendaftaran['pendaftaran']['nomor_pendaftaran'];
                    }
                )
                ->addColumn(
                    'datetime',
                    function ($dataPasien) {
                        $datetime = RiwayatPasien::where('log_type', '=', $dataPasien->log_type)
                            ->where('log_id', '=', $dataPasien->log_id)
                            ->where('pasien_id', '=', $dataPasien->pasien_id)
                            ->with('pendaftaran')->first();
                        return $datetime['pendaftaran']['datetime'];
                    }
                )
                ->addIndexColumn()
                ->rawColumns(['action', 'nomor_pendaftaran', 'datetime'])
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
            $dataTransaksi = LogDeposit::where('mahasiswa_id', '=', Auth()->user()->username)->where('deleted_at', '=', null)->get();
            return DataTables::of($dataTransaksi)
                ->addColumn(
                    'tanggal',
                    function ($dataTransaksi) {
                        return Carbon::parse($dataTransaksi->tanggal)->format('dd-mm-yyyy');
                    }
                )
                ->addIndexColumn()
                ->make(true);
        }
    }
}
