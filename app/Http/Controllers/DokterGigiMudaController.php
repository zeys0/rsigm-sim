<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\RiwayatPasien;
use App\LogTindakan;
use App\User;
use App\LogDeposit;

use App\Repositories\LogDepositRepository;

use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;
use DB;

class DokterGigiMudaController extends Controller
{
    /**
     * Halaman index dgm
     *
     * @return view
     */
    public function index(LogDepositRepository $logDepositRepository)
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
        $listTransaksi = $logDepositRepository->getDepositWithTindakanHistory(Auth()->user()->id, 10);
        $isMhsBaru = $this->checkIsMhsBaru();

        foreach ($listTransaksi as $listTransaksis) {
            $listTransaksis->saldo = $logDepositRepository->getSaldo($listTransaksis->tanggal, Auth()->user()->id, $listTransaksis->deposit_out);
        }

        return view('pages.mahasiswa.index_dgm', compact('dataPengeluaran', 'month', 'semester', 'riwayatPengeluaran', 'listTransaksi', 'isMhsBaru'));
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
            $mahasiswa_id = Auth()->user()->id;
            $dataPasien = DB::select(
                "SELECT
                    a.log_table, a.pasien_id, a.log_type, a.nama_tindakan, a.log_id, b.nama as nama_pasien, b.nomor_rm,
                    c.status, c.mahasiswa_id, c.supervisor_id, u.username, u.name AS nama_mahasiswa, u2.name AS nama_supervisor,
                    lp.id as pendaftaran_id, lp.nomor_pendaftaran, lp.datetime
                FROM log_tindakan a
                INNER JOIN pasien b ON a.pasien_id = b.id
                INNER	JOIN log_klinik_integrasi c ON c.id = a.log_id
                INNER JOIN users u ON u.id = c.mahasiswa_id
                INNER JOIN log_pendaftaran lp ON lp.id = c.log_pendaftaran_id
                LEFT JOIN users u2 ON u.id = c.supervisor_id
                WHERE
                    a.log_type = 'Klinik Integrasi'
                    AND c.mahasiswa_id = $mahasiswa_id
                ORDER BY a.id ASC, log_id DESC "

            );

            $newDataPasien = [];
            $newPasienKey = [];
            $newKey = 0;
            foreach($dataPasien as $pasienKey => $pasienValue){
                if(!in_array($pasienValue->log_id,$newPasienKey)){
                    ++$newKey;
                    $newDataPasien[$newKey] = $pasienValue;
                    $newDataPasien[$newKey]->list_tindakan = array();
                }

                array_push($newDataPasien[$newKey]->list_tindakan, $pasienValue->nama_tindakan);
                $newPasienKey[]  = $pasienValue->log_id;
            }

            return DataTables::of($newDataPasien)
                ->addColumn(
                    'action',
                    function ($data) {
                        return '<a href="' . url('pendaftaran/' . $data->pendaftaran_id) . '" class="btn btn-xs btn-round btn-success">
                            <i class="la flaticon-search-2"></i>
                        </a>';
                    }
                )
                ->addColumn(
                    'tindakan',
                    function ($data) {
                        $list = '';
                        foreach ($data->list_tindakan as $listTindakan) {
                            $list .= $listTindakan.'<br>';
                        }
                        return $list;
                    }
                )
                ->addColumn(
                    'tanggal',
                    function ($data) {
                        return Carbon::parse($data->datetime)->locale('id')->isoFormat('Do MMMM YYYY');
                    }
                )
                ->addIndexColumn()
                ->rawColumns(['action', 'tindakan'])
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
            $dataTransaksi = $logDepositRepository->getDepositWithTindakanHistory(Auth()->user()->id);
            return DataTables::of($dataTransaksi)
                ->addColumn(
                    'tanggal',
                    function ($dataTransaksi) {
                        return Carbon::parse($dataTransaksi->tanggal)->locale('id')->isoFormat('Do MMMM YYYY');
                    }
                )
                ->addColumn(
                    'keterangan',
                    function ($dataTransaksi) {
                        $tindakan = "";
                        foreach (explode(",", $dataTransaksi->tindakan) as $list) {
                            if ($list == "Deposit masuk") {
                                $tindakan = "Top Up Prospektif";
                            } else {
                                $tindakan .= "- $list <br/>";
                            }
                        }
                        return $tindakan;
                    }
                )
                ->addColumn(
                    'total',
                    function ($dataTransaksi) {
                        if ($this->checkIsMhsBaru()) {
                            return 0;
                        }

                        if ($dataTransaksi->deposit_out == 0) {
                            return $dataTransaksi->deposit_in;
                        } else {
                            return "-" . $dataTransaksi->deposit_out;
                        }
                    }
                )
                ->addColumn(
                    'saldo',
                    function ($dataTransaksi) use ($logDepositRepository) {
                        if ($this->checkIsMhsBaru()) {
                            return 0;
                        }

                        $saldo = $logDepositRepository->getSaldo($dataTransaksi->tanggal, Auth()->user()->id);

                        return number_format($saldo);
                    }
                )
                ->addIndexColumn()
                ->rawColumns(['tanggal', 'total', 'saldo', 'keterangan'])
                ->make(true);
        }
    }

    function checkIsMhsBaru()
    {
        $batasMhsBaru = Carbon::parse('2022-10-01');
        $isMhsBaru = Auth()->user()->created_at && Auth()->user()->created_at != null ? Carbon::parse(Auth()->user()->created_at)->gte($batasMhsBaru) : false;
        return $isMhsBaru;
    }
}
