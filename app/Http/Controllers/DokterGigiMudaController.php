<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\RiwayatPasien;
use App\LogTindakan;
use App\User;
use App\LogDeposit;

use App\Repositories\LogDepositRepository;

use Carbon\Carbon;
use Yajra\DataTables\DataTables;
use DB;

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

        $dokter_id = Auth()->user()->id;
        $dataPasien = DB::select(
            "SELECT
                a.log_status, b.nomor_pendaftaran, b.datetime, c.nomor_rm, c.nama as nama_pasien, a.log_type
            FROM
                riwayat_pasien a
            INNER JOIN
                log_pendaftaran b ON a.log_pendaftaran_id = b.id
            INNER JOIN 
                pasien c ON b.pasien_id = c.id 
            WHERE 
                a.log_type NOT IN ('Billing', 'Farmasi', 'Pendaftaran')
                AND 1 = 
                CASE
                    WHEN a.log_type = 'Spesialis' THEN (SELECT 1 FROM log_spesialis ls WHERE ls.dokter_id = $dokter_id AND a.log_id = ls.id)
                    WHEN a.log_type = 'Rawat Inap' THEN (SELECT 1 FROM log_rawat_inap lri WHERE lri.dokter_id = $dokter_id AND a.log_id = lri.id)
                    WHEN a.log_type = 'IGD' THEN (SELECT 1 FROM log_igd li WHERE li.dokter_id = $dokter_id AND a.log_id = li.id)
                    WHEN a.log_type = 'Oral Screening' THEN (SELECT 1 FROM log_oral_screening los WHERE los.dokter_id = $dokter_id AND a.log_id = los.id)
                    ELSE 0
                END
            ORDER BY
                b.datetime DESC
            LIMIT 0, 5
            "
        );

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
            $dataPasien = DB::select(
                "SELECT 
                    a.log_table, a.pasien_id, a.log_type, a.nama_tindakan, a.log_id, b.nama as nama_pasien, b.nomor_rm,
                CASE
                    WHEN a.log_table = 'log_igd' THEN (SELECT li.log_pendaftaran_id FROM log_igd li INNER JOIN log_pendaftaran lp ON  li.log_pendaftaran_id = lp.id  WHERE li.id = a.log_id)
                    WHEN a.log_table = 'log_rawat_inap' THEN (SELECT lri.log_pendaftaran_id FROM log_rawat_inap lri INNER JOIN log_pendaftaran lp ON  lri.log_pendaftaran_id = lp.id  WHERE lri.id = a.log_id)
                    WHEN a.log_table = 'log_spesialist' THEN (SELECT ls.log_pendaftaran_id FROM log_spesialis ls INNER JOIN log_pendaftaran lp ON  ls.log_pendaftaran_id = lp.id  WHERE ls.id = a.log_id)
                    ELSE 0
                END as pendaftaran_id,
                CASE
                    WHEN a.log_table = 'log_igd' THEN (SELECT lp.nomor_pendaftaran FROM log_igd li INNER JOIN log_pendaftaran lp ON  li.log_pendaftaran_id = lp.id  WHERE li.id = a.log_id)
                    WHEN a.log_table = 'log_rawat_inap' THEN (SELECT lp.nomor_pendaftaran FROM log_rawat_inap lri INNER JOIN log_pendaftaran lp ON  lri.log_pendaftaran_id = lp.id  WHERE lri.id = a.log_id)
                    WHEN a.log_table = 'log_spesialist' THEN (SELECT lp.nomor_pendaftaran FROM log_spesialis ls INNER JOIN log_pendaftaran lp ON  ls.log_pendaftaran_id = lp.id  WHERE ls.id = a.log_id)
                    ELSE 0
                END as nomor_pendaftaran,
                CASE
                    WHEN a.log_table = 'log_igd' THEN (SELECT lp.datetime FROM log_igd li INNER JOIN log_pendaftaran lp ON  li.log_pendaftaran_id = lp.id  WHERE li.id = a.log_id)
                    WHEN a.log_table = 'log_rawat_inap' THEN (SELECT lp.datetime FROM log_rawat_inap lri INNER JOIN log_pendaftaran lp ON  lri.log_pendaftaran_id = lp.id  WHERE lri.id = a.log_id)
                    WHEN a.log_table = 'log_spesialist' THEN (SELECT lp.datetime FROM log_spesialis ls INNER JOIN log_pendaftaran lp ON  ls.log_pendaftaran_id = lp.id  WHERE ls.id = a.log_id)
                    ELSE 0
                END as tanggal,
                (SELECT rp.log_status FROM riwayat_pasien rp WHERE a.log_id = rp.log_id AND a.log_table = rp.log_table AND a.pasien_id = rp.pasien_id) as log_status
                FROM
                    log_tindakan a
                INNER JOIN
                    pasien b
                ON
                    a.pasien_id = b.id"
            );
            return DataTables::of($dataPasien)
                ->addColumn(
                    'action',
                    function ($dataPasien) {
                        return '<a href="' . url('pendaftaran/' . $dataPasien->pendaftaran_id) . '" class="btn btn-xs btn-round btn-success">
                            <i class="la flaticon-search-2"></i>
                        </a>';
                    }
                )
                ->addColumn(
                    'nomor_pendaftaran',
                    function ($dataPasien) {
                        return $dataPasien->nomor_pendaftaran;
                    }
                )
                ->addColumn(
                    'datetime',
                    function ($dataPasien) {
                        return $dataPasien->tanggal;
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
     * @param $request              menerima data
     * @param $logDepositRepository mengolah data
     * 
     * @return datatable
     */
    public function getHistoryTransaction(Request $request, LogDepositRepository $logDepositRepository)
    {
        if ($request->ajax()) {
            $dataTransaksi = $logDepositRepository->getDepositHistory()->get();
            return DataTables::of($dataTransaksi)
                ->addColumn(
                    'tanggal',
                    function ($dataTransaksi) {
                        return Carbon::parse($dataTransaksi->tanggal)->locale('id')->isoFormat('Do MMMM YYYY');
                    }
                )
                ->addColumn(
                    'total',
                    function ($dataTransaksi) {
                        if ($dataTransaksi->deposit_out == 0) {
                            return number_format($dataTransaksi->deposit_in);
                        } else {
                            return number_format($dataTransaksi->deposit_out);
                        }
                    }
                )
                ->addColumn(
                    'saldo',
                    function ($dataTransaksi) use ($logDepositRepository) {
                        if ($dataTransaksi->deposit_out != 0) {
                            $saldo = $logDepositRepository->getSaldo($dataTransaksi->tanggal, $dataTransaksi->deposit_out);
                        } else {
                            $saldo = $logDepositRepository->getSaldo($dataTransaksi->tanggal);
                        }
                        return number_format($saldo);
                    }
                )
                ->addIndexColumn()
                ->rawColumns(['tanggal', 'total', 'saldo'])
                ->make(true);
        }
    }
}
