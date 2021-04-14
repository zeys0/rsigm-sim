<?php

namespace App\Http\Controllers;

use App\Kamar;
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
            ->with('kamar.kamar_type')
            ->orderby('log_rawat_inap.id', 'desc');
        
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
            // $element    = $request->element;
            // $sisi       = $request->sisi;
            // $diagnosa   = $request->diagnosa;
            // $tindakan   = $request->tindakan;

            // Cek jika ganti kamar, kamar sebelumnya diset ready dulu baru di set ready lagi (jika kamar tidak berubah tetap sama)
            $checkIfChangeKamar = Kamar::where('id', LogRawatInap::where('id', $request->log_id)->first()->kamar_id)->update(['status_kamar' => 'Ready']);

            LogRawatInap::where('id', '=', $request->log_id)
                ->update(
                    [
                        'kamar_id'    => $request->kamar_id,
                        'dokter_id'   => $request->dokter_id,
                        'information' => $request->keterangan,
                        'status'      => isset($request->finalize) ? StatusTransaksi::DONE : StatusTransaksi::READY,
                    ]
                );

            $rawatInapRepository->updateKetersediaanKamar($request->kamar_id, 'Not Ready');

            if (isset($request->finalize)) {
                DB::update(
                    "UPDATE riwayat_pasien SET log_status='Done' 
                    WHERE log_type='Rawat Inap' AND log_table='log_rawat_inap' AND log_id=$request->log_id;"
                );

                $rawatInapRepository->updateKetersediaanKamar($request->kamar_id, 'Ready');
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

    public function insertTindakanRawatInap(Request $request, RawatInapRepository $rawatInapRepository)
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
                    'message' => 'Jenis Tarif masih kosong, Harap isi tindakan',
                    'note' => ''
                );
                return response()->json($response); 
            }
            $dataTindakan = $request->all();
            $response = $rawatInapRepository->insertTindakan($dataTindakan, $masterTarif, $tarif_jenis_id);
            return response()->json($response);
        }
        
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

    public function deleteTindakan(Request $request, RawatInapRepository $rawatInapRepository)
    {
        $deleteTindakan = $rawatInapRepository->deleteTindakan($request->id);

        if ($deleteTindakan) {
            $response = [
                'status' => true,
                'message' => 'Tindakan berhasil dihapus',
                'note' => '',
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Tindakan gagal dihapus',
                'note' => '',
            ];
        }

        return response()->json($response);
    }

    public function updateKetersediaanKamar($pendaftaranid, RawatInapRepository $rawatInapRepository)
    {
        $kamarId = $rawatInapRepository->getByPendaftaran($pendaftaranid);
        return $rawatInapRepository->updateKetersediaanKamar($kamarId->kamar_id, 'Not Ready');
        
    }

}
