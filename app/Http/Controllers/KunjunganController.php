<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\LogPendaftaran;
use App\LogTindakan;
use App\RiwayatPasien;

use Datatables;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KunjunganController extends Controller
{
    public function index()
    {
        $data['app'] = $this->app;
        return view('pages.kunjungan.laporan_kunjungan_hapus', $data);
    }

    public function data(Request $request)
    {
        $tanggalAwal = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggalAkhir = date('Y-m-d', strtotime($request->tanggal_akhir));
        $pasienType = $request->pasien_type;

        if ($pasienType != 'all') {
            $dataPendaftaranPasien = LogPendaftaran::whereDate('datetime', '>=', $tanggalAwal)
                ->whereDate('datetime', '<=', $tanggalAkhir)
                ->where('pasien_type', $pasienType)
                ->whereIn(
                    'id',
                    function ($query) {
                        $query->select('log_pendaftaran_id')->from('riwayat_pasien');
                    }
                )
                ->with(['pasien', 'master_instalasi']);
        } else {
            $dataPendaftaranPasien = LogPendaftaran::whereDate('datetime', '>=', $tanggalAwal)
                ->whereDate('datetime', '<=', $tanggalAkhir)
                ->whereIn(
                    'id',
                    function ($query) {
                        $query->select('log_pendaftaran_id')->from('riwayat_pasien');
                    }
                )
                ->with(['pasien', 'master_instalasi']);
        }

        return Datatables::of($dataPendaftaranPasien)
            ->addColumn(
                'created_at',
                function ($dataPendaftaranPasien) {
                    return Carbon::parse($dataPendaftaranPasien->created_at)->locale('id')->isoFormat('Do MMMM YYYY');
                }
            )
            ->addColumn(
                'namaPasien',
                function ($dataPendaftaranPasien) {
                    return (isset($dataPendaftaranPasien->pasien->nama)) ? $dataPendaftaranPasien->pasien->nama :  '';
                }
            )
            ->addColumn(
                'instalasi',
                function ($dataPendaftaranPasien) {
                    $getRiwayatPasienList   = $dataPendaftaranPasien->riwayat_pasien;
                    $resultList             = '<b><u>' . $dataPendaftaranPasien->master_instalasi->nama . '</u></b><br>';
                    foreach ($getRiwayatPasienList as $riwayatPasienList) {
                        if ($riwayatPasienList->log_type <> 'Pendaftaran') {
                            if ($riwayatPasienList->log_status == 'Ready') {
                                $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->master_unit->unit . '<br>';
                            } else {
                                $resultList .= '<i class="fas fa-check-square" style="color: #0b690b;"></i> ' . $riwayatPasienList->master_unit->unit . '<br>';
                            }
                        }
                    }
                    return $resultList;
                }
            )
            ->addColumn(
                'action',
                function ($dataPendaftaranPasien) {
                    return  '<a class="btn btn-xs btn-round btn-danger btn-hapus"
                                onClick="hapus_data(' . $dataPendaftaranPasien->id . ');">
                                <i class="icon-trash"></i>
                            </a>';
                }
            )
            ->addColumn(
                'nomor_rm',
                function ($dataPendaftaranPasien) {
                    return $dataPendaftaranPasien->pasien->nomor_rm;
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action', 'instalasi'])
            ->make(true);
    }

    public function delete(Request $request)
    {
        $this->validate(
            $request,
            [
                'id'=> 'required'
            ]
        );

        LogTindakan::where('log_pendaftaran_id', $request->id)->delete();
        RiwayatPasien::where('log_pendaftaran_id', $request->id)->delete();
        $resultDelete = LogPendaftaran::where('id', $request->id)->delete();

        if ($resultDelete) {
            $response   = array(
                'status'    => true,
                'message'   => 'Hapus data sukses.'
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Hapus data gagal.'
            );
        }
        return response()->json($response);
    }
}
