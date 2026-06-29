<?php

namespace App\Http\Controllers;

use App\Kamar;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Pasien;
use App\Karyawan;
use App\LogRekamMedis;
use App\MasterUnit;
use App\MasterTarif;
use App\Repositories\RawatInapRepository;
use Illuminate\Http\Request;
use App\Models\LogType;
use App\Models\StatusTransaksi;
use App\Repositories\LogTindakanRepository;
use App\Services\DatatableService;

class RawatInapController extends Controller
{
    public function index()
    {
        $request_path = request()->path();
        switch ($request_path) {
            case 'ibs':
                # code...
                $data['title'] = 'Instalasi Bedah Sentral (IBS)';
                $data['tipe'] = LogType::IBS;
                $data['unit_id'] = 22;
                $page = 'transaction_ibs';
                break;

            case 'rawatInap';
                # code...
                $data['title'] = 'Rawat Inap';
                $data['tipe'] = 'Rawat Inap';
                $data['unit_id'] = 19;
                $page = 'transaction_rawat_inap';
                break;

            default:
                # code...
                break;
        }
        return view('pages.rawat_inap.' . $page, $data);
    }

    public function report()
    {
        return view('pages.rawat_inap.report_rawat_inap');
    }

    public function list(Request $request, DatatableService $datatableService, RawatInapRepository $RawatInapRepository)
    {

        $data = $RawatInapRepository->getInRangeWithStatusFilter($request->tanggal_awal, $request->tanggal_akhir, $request->status_finalisasi, $request->filter_pasien);

        return $datatableService->logTransaction(
            $data,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    public function dataRawatInap(Request $request, DatatableService $datatableService)
    {
        $data = LogRekamMedis::where('tipe', LogType::RAWAT_INAP)
            ->with('pasien')
            ->with('pendaftaran:id,nomor_pendaftaran')
            ->with('kamar.kamar_type')
            ->orderby('log_rekam_medis.id', 'desc');

        return $datatableService->logTransaction(
            $data, function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    public function datatables(Request $request, DatatableService $datatableService)
    {
        $start = date('Y-m-d', strtotime($request->tanggal_awal));
        $end = date('Y-m-d', strtotime($request->tanggal_akhir));
        $data = LogRekamMedis::select('log_rekam_medis.*')
            ->where('log_rekam_medis.tipe', $request->tipe ?? 'Rawat Inap')
            ->where('log_rekam_medis.deleted_at', null)
            ->when($request->status != 'All', function ($query) use ($request) {
                return $query->where('log_rekam_medis.status', $request->status);
            })
            ->when(isset($request->filter_pasien) && $request->filter_pasien != 'All', function ($query) use ($request) {
                return $query->where('log_rekam_medis.pasien_id', $request->filter_pasien);
            })
            ->where(DB::raw('DATE(log_rekam_medis.created_at)'), '>=', $start)
            ->where(DB::raw('DATE(log_rekam_medis.created_at)'), '<=', $end)
            ->with('pasien')
            ->with('pendaftaran:id,nomor_pendaftaran')
            ->with('kamar.kamar_type')
            ->orderby('log_rekam_medis.id', 'desc');

        return $datatableService->logTransaction(
            $data, function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    public function updateRawatInap(Request $request, RawatInapRepository $rawatInapRepository)
    {
        DB::beginTransaction();
        try {
            // Cek jika ganti kamar, kamar sebelumnya diset ready dulu
            // baru di set ready lagi (jika kamar tidak berubah tetap sama)
            $checkIfChangeKamar = Kamar::where('id', LogRekamMedis::where('id', $request->log_id)->first()->kamar_id)
                ->update(['status_kamar' => 'Ready']);

            LogRekamMedis::where('id', '=', $request->log_id)
                ->where('tipe', LogType::RAWAT_INAP)
                ->update(
                    [
                        'kamar_id'    => $request->kamar_id,
                        'dokter_id'   => $request->dokter_id,
                        'information' => $request->keterangan,
                        'status'      => isset($request->finalize) ? StatusTransaksi::DONE : StatusTransaksi::READY,
                    ]
                );

            // Simpan Tindakan
            if (isset($request->tindakan_id) && $request->biaya_tindakan>0) {
                if (empty($request->tenaga_medis_id) || empty($request->sebagai)) {
                    $response   = array(
                        'status'        => false,
                        'message'       => 'Mohon, masukan nama atau status tenaga medis',
                    );
                    return response()->json($response);
                }
                $logTindakanRepository = new LogTindakanRepository;
                $logTindakanRepository->simpanTindakan($request, 'Rawat Inap', 'log_rekam_medis', $request->spesialis_id);
            }

            if (isset($request->finalize)) {
                DB::update(
                    "UPDATE riwayat_pasien SET log_status='Done'
                    WHERE log_type='Rawat Inap' AND log_table='log_rekam_medis' AND log_id=$request->log_id;"
                );
            }
            $rawatInapRepository->updateKetersediaanKamar();
            DB::commit();
            // all good
            $response = array(
                'status' => true,
                'message' => 'Update data sukses.',
                'note' => '',
            );
        } catch (\Exception $e) {
            DB::rollback();
            // something went wrong
            $response = array(
                'status' => false,
                'message' => 'Update data gagal.',
                'note' => $e->getMessage(),
            );
        }

        return response()->json($response);
    }

    public function insertTindakanRawatInap(Request $request, LogTindakanRepository $logTindakanRepository)
    {
        if (!empty($request->tindakan_id)) {
            $createTindakan = $logTindakanRepository->simpanTindakan($request, 'Rawat Inap', 'log_rekam_medis', $request->log_id);
            if ($createTindakan == true) {
                $response = array(
                    'status' => true,
                    'message' => 'Update data sukses.',
                    'note' => '',
                );
            } else {
                $response = array(
                    'status' => false,
                    'message' => 'Update data gagal.',
                    'note' => '',
                );
            }
            return response()->json($response);
        }

    }

    public function getDetailTarif(Request $request)
    {
        $tarif_jenis_id = MasterUnit::where('id', '=', '19')->value('tarif_jenis_id');
        $data = MasterTarif::with('masterTindakan', 'jenisTarif')
            ->where('tindakan_id', $request->tindakanId)
            ->where('tarif_jenis_id', $tarif_jenis_id)
            ->first();

        return response()->json($data);
    }

    public function dataPasienSelectOption(Request $request)
    {
        $data_pasien = Pasien::select('id', 'nama')
            ->where('deleted_at', '=', null)
            ->where(DB::raw('UPPER(nama)'), 'like', '%' . strtoupper($request->q) . '%')
            ->limit($request->page)
            ->orderBy('nama', 'asc')
            ->get()
            ->toArray();

        foreach ($data_pasien as $option) {
            $data[] = [
                'id' => $option['id'],
                'text' => $option['nama'],
            ];
        }

        return response()->json($data);
    }

    public function dataDokterSelectOption(Request $request)
    {
        $data_dokter_select_option = Karyawan::select('id', 'name')
            ->where('deleted_at', '=', null)
            ->where(DB::raw('UPPER(name)'), 'like', '%' . strtoupper($request->q) . '%')
            ->where('tipe', 'dokter')
            ->limit($request->page)
            ->get()
            ->toArray();

        foreach ($data_dokter_select_option as $option) {
            $data[] = [
                'id' => $option['id'],
                'text' => $option['name'],
            ];
        }

        return response()->json($data);
    }
}
