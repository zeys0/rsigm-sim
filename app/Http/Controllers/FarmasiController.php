<?php

namespace App\Http\Controllers;

use App\LogFarmasi;
use App\LogFarmasiDetail;
use App\RiwayatPasien;
use App\Services\DatatableService;
use Illuminate\Http\Request;
use App\Helpers\CustomHelpers;
use App\Repositories\LogFarmasiRepository;
use DB; 

class FarmasiController extends Controller
{
    public function index() 
    {
        $data['app'] = $this->app;
        return view('pages.farmasi.farmasi_list', $data);
    }

    public function listAntrian(Request $request, DatatableService $datatableService, LogFarmasiRepository $LogFarmasiRepository) 
    {
        $listDataDone = [];
        $logPendaftaranId = $LogFarmasiRepository->getLogIdPendaftaran();
        for ($indexId = 0; $indexId < count($logPendaftaranId); $indexId++) {
            $farmasiId = $LogFarmasiRepository->getReadyFarmasiId($logPendaftaranId[$indexId]->log_pendaftaran_id);
            if (!empty($farmasiId)) {
                $listDataDone[$indexId] = $farmasiId[0]->log_pendaftaran_id;
            }
        }
        $listDataFarmasi = $LogFarmasiRepository->getDataAntrian($listDataDone);

        return $datatableService->logTransaction(
            $listDataFarmasi,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );

    }

    public function simpanDataObat(Request $request)
    {
        $log_farmasi_id = $request->log_farmasi_id;
        
        for ($i = 0; $i < $request->totalObat; $i++) {
            try {
                DB::beginTransaction();
                LogFarmasiDetail::where('log_farmasi_id', $log_farmasi_id)
                    ->where('obat_id', $request->obat_id[$i])    
                    ->update(
                        [
                            'log_farmasi_id' => $log_farmasi_id,
                            'obat_id' => $request->obat_id[$i],   
                            'dosis' => $request->dosis[$i],
                            'jumlah' => CustomHelpers::parseNumber($request->jumlah[$i]),
                            'harga_jual' => CustomHelpers::parseNumber($request->total[$i]),
                            'cara_pemberian' => $request->cara_pemberian[$i], 
                            'waktu_pemberian' => $request->waktu_pemberian[$i]
                        ]
                    );
                RiwayatPasien::where('id', $request->riwayatPasienId)
                    ->update(
                        [
                            'log_status' => 'Done'
                        ]
                    );
                
                DB::commit();
                $response = [
                    'status' => true,
                    'message' => 'Berhasil menyimpan data'
                ];
            } catch (\Exception $e) {
                DB::rollback();
                $response = [
                    'status' => false,
                    'message' => 'Gagal mengedit data'
                ];
                throw $e;
            }
        }

        return response()->json($response);
    }
}
