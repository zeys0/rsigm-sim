<?php

namespace App\Http\Controllers;

use DB;
use Auth;
use App\LogRawatInap;
use App\Pasien;
use App\LogTindakan;
use App\LogTindakanKaryawan;
use App\Karyawan;
use App\Repositories\RawatInapRepository; 
use Illuminate\Http\Request;
use App\Models\StatusTransaksi;
use App\Services\DatatableService;

class RawatInapController extends Controller
{
    public function index()
    {
        $data['app'] = $this->app;
        return view('pages.rawat_inap.transaction_rawat_inap', $data);
    }

    public function report()
    {
        $pasienId   = LogRawatInap::distinct()->get('pasien_id');
        $dokterId   = LogRawatInap::distinct()->get('dokter_id');
        $pasienList = Pasien::whereIn('id', $pasienId)->get();
        $dokterList = Karyawan::whereIn('id', $dokterId)->get();
        return view('pages.rawat_inap.report_rawat_inap', compact('dokterList', 'pasienList')); 
    }

    public function list(Request $request, DatatableService $datatableService, RawatInapRepository $RawatInapRepository)
    {
        if ($request->status_finalisasi == "All" && $request->filter_dokter == "semua" && $request->filter_pasien == "semua") {
            $data = $RawatInapRepository->getInrange($request->tanggal_awal, $request->tanggal_akhir);
        } else if ($request->status_finalisasi == "All") {
            $data = $RawatInapRepository->getInRangeWithStatusFilter($request->tanggal_awal, $request->tanggal_akhir, $request->filter_dokter, $request->filter_pasien);
        }

        return $datatableService->logTransaction(
            $data,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }


    public function dataRawatInap(Request $request, DatatableService $datatableService)
    {
        $data = LogRawatInap::with('pasien')
            ->with('pendaftaran:id,nomor_pendaftaran')
            ->with('kamar.kamar_type');

        return $datatableService->logTransaction(
            $data, function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    public function updateRawatInap(Request $request)
    {
        DB::beginTransaction();
        try {
            // $element    = $request->element;
            // $sisi       = $request->sisi;
            // $diagnosa   = $request->diagnosa;
            // $tindakan   = $request->tindakan;

            LogRawatInap::where('id', '=', $request->log_id)
                ->update(
                    [
                        'kamar_id'    => $request->kamar_id,
                        'dokter_id'   => $request->dokter_id,
                        'information' => $request->keterangan,
                        'status'      => isset($request->finalize) ? StatusTransaksi::DONE : StatusTransaksi::READY,
                    ]
                );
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

    public function insertTindakanRawatInap(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->tindakan_id;
            $request->tenaga_medis_id;
            $request->keterangan_tindakan;

            $LogTindakanId  = LogTindakan::create(
                [
                    'log_type'          => 'Rawat Inap',
                    'log_table'         => 'log_rawat_inap',
                    'log_id'            => $request->log_id,
                    'tindakan_id'       => $request->tindakan_id,
                    'keterangan'        => $request->keterangan_tindakan,
                    'harga'             => 0,
                    'user_id'           => Auth::user()->id
                ]
            )->id;

            for ($i = 0; $i < count($request->tenaga_medis_id); $i++) {
                LogTindakanKaryawan::create(
                    [
                        'log_tindakan_id'   => $LogTindakanId,
                        'karyawan_id'       => $request->tenaga_medis_id[$i],
                        'sebagai'           => $request->sebagai[$i]
                    ]
                );
            }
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
}
