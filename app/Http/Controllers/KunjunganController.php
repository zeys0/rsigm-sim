<?php

namespace App\Http\Controllers;

use App\LogBilling;
use App\LogFarmasi;
use App\LogIgd;
use App\LogKlinikIntegrasi;
use App\LogOralScreening;
use Illuminate\Http\Request;
use App\LogPendaftaran;
use App\LogRadiologi;
use App\LogRawatInap;
use App\LogRekamMedis;
use App\LogSpesialis;
use App\LogTindakan;
use App\MasterUnit;
use App\RiwayatPasien;

use Yajra\DataTables\DataTables;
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

        try {
            DB::beginTransaction();
            $data = RiwayatPasien::where([
                ['log_pendaftaran_id', $request->id],
                ['log_type', '!=', 'Pendaftaran']
            ])->get();
            foreach($data as $data) {
                switch($data->unit_id)
                {
                    case 17: //Billing
                        LogBilling::where('log_pendaftaran_id', $request->id)->delete();
                        break;
                    case 8: //Farmasi
                        LogFarmasi::where('log_pendaftaran_id', $request->id)->delete();
                        break;
                    case 18: //IGD Umum
                        LogIgd::where('log_pendaftaran_id', $request->id)->delete();
                        break;
                    case MasterUnit::IGD_ID: //IGD Dental
                        LogIgd::where('log_pendaftaran_id', $request->id)->delete();
                        break;
                    case 20: //klinik integrasi
                        LogKlinikIntegrasi::where('log_pendaftaran_id', $request->id)->delete();
                        break;
                    case MasterUnit::ORAL_SCREENING_ID:
                        LogOralScreening::where('log_pendaftaran_id', $request->id)->delete();
                        break;
                    case MasterUnit::RADIOLOGI_ID:
                        LogRadiologi::where('log_pendaftaran_id', $request->id)->delete();
                        break;
                    case MasterUnit::RAWAT_INAP:
                        LogRawatInap::where('log_pendaftaran_id', $request->id)->delete();
                        LogRekamMedis::where('log_pendaftaran_id', $request->id)->where('tipe', 'Rawat Inap')->delete();
                        break;
                    default: //spesialis
                        LogSpesialis::where('log_pendaftaran_id', $request->id)->delete();
                }
            }
            LogTindakan::where('log_pendaftaran_id', $request->id)->delete();
            RiwayatPasien::where('log_pendaftaran_id', $request->id)->delete();
            LogPendaftaran::where('id', $request->id)->delete();

            DB::commit();
            $response   = array(
                'status'    => true,
                'message'   => 'Hapus data sukses.'
            );
        } catch(\Exception $e) {
            DB::rollback();
            $response = [
                'status' => false,
                'message' => 'Hapus data gagal.'
            ];
            throw $e;
        }

        return response()->json($response);
    }
}
