<?php

namespace App\Http\Controllers;

use DB;
use Auth;
use App\LogRawatInap;
use App\Pasien;
use App\Karyawan;
use App\MasterUnit;
use App\LogTindakan;
use App\MasterTarif;
use App\LogTindakanKaryawan;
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
        if (!empty($request->tindakan_id)) {
            $tarif_jenis_id = MasterUnit::where('id', '=', '19')->value('tarif_jenis_id');
            $masterTarif = MasterTarif::with('masterTindakan', 'jenisTarif')
                ->where('tindakan_id', $request->tindakan_id)
                ->where('tarif_jenis_id', $tarif_jenis_id)
                ->first();

            if ($masterTarif == null) {
                $response = array(
                    'status' => false,
                    'message' => 'Jenis Tarif masih kosong, Harap isi tindakan' ,
                    'note' => ''
                );
                return response()->json($response);
            }
        }

        DB::beginTransaction();
        try {
            $request->tindakan_id;
            $request->tenaga_medis_id;
            $request->keterangan_tindakan;

            $LogTindakanId  = LogTindakan::create(
                [ 
                    'log_type'          => 'Rawat Inap',
                    'log_table'         => 'log_rawat_inap',
                    'tindakan_id'   => $request->tindakan_id,
                    'log_id'            => $request->log_id,
                    'tarif_jenis_id' => $tarif_jenis_id,
                    'keterangan'    => $request->keterangan_tindakan,
                    'kode_tindakan' => $masterTarif->masterTindakan->kode_tindakan, 
                    'nama_tindakan' => $masterTarif->masterTindakan->tindakan, 
                    'nama_tarif_jenis' => $masterTarif->jenisTarif->nama_tarif_jenis,
                    'fixed_cost' => $masterTarif->fixed_cost,
                    'variable_cost' => $masterTarif->variable_cost ,
                    'total_cost' => $masterTarif->total_cost,  
                    'laba' => $masterTarif->laba, 
                    'harga_jual' => $masterTarif->harga_jual, 
                    'jasa_medis' => $masterTarif->jasa_medis,  
                    'tarif' => $masterTarif->tarif,
                    'tarif_pembulatan' => $masterTarif->tarif_pembulatan, 
                    'user_id'       => Auth::user()->id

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

    public function dataPasienSelectOption(Request $request)
    {
        $data_pasien = Pasien::select('id', 'nama')                 
            ->where('deleted_at', '=', null) 
            ->where(DB::raw('UPPER(nama)'), 'like', '%' . strtoupper($request->q) . '%')
            ->limit($request->page)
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
        $data_dokter_select_option = Karyawan::select('id', 'nama')                 
            ->where('deleted_at', '=', null) 
            ->where(DB::raw('UPPER(nama)'), 'like', '%' . strtoupper($request->q) . '%')
            ->where('tipe', 'dokter')
            ->limit($request->page) 
            ->get()
            ->toArray();

        foreach ($data_dokter_select_option as $option) {
            $data[] = [
                'id' => $option['id'], 
                'text' => $option['nama'],
            ];
        }

        return response()->json($data);
    }

}
