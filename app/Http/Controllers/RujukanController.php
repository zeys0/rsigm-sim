<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateRujukanRequest;
use App\MasterUnit;
use App\Repositories\RujukanRepository;
use App\Services\IgdService;
use App\Services\OralScreeningService;
use App\Services\PendaftaranService;
use App\Services\RawatInapService;
use App\Repositories\LogTindakanRepository; 
use App\MasterTindakan;
use App\LogTindakan;
use Auth;
use DB;

class RujukanController extends Controller
{

    public function createRujukan(
        CreateRujukanRequest $request,
        IgdService $igdService,
        OralScreeningService $oralScreeningService,
        PendaftaranService $pendaftaranService,
        RujukanRepository $rujukanRepository,
        RawatInapService $rawatInapService, 
        LogTindakanRepository $LogTindakanRepository
    ) {
        DB::beginTransaction();
        try {
            switch ($request->unit_id) {
                case MasterUnit::IGD_ID:
                    $riwayatPasien = $igdService->createLogIgd(
                        $request->log_pendaftaran_id,
                        'Dental',
                        Auth::user()->id,
                        $request->pasien_id,
                        ''
                    );
                    break;
                case MasterUnit::ORAL_SCREENING_ID:
                    $riwayatPasien = $oralScreeningService->createOralScreening(
                        $request->log_pendaftaran_id,
                        Auth::user()->id,
                        $request->pasien_id
                    );

                    break;
                case MasterUnit::RADIOLOGI_ID:
                    $riwayatPasien = $pendaftaranService->createUnitLog(
                        $request->log_pendaftaran_id,
                        Auth::user()->id,
                        $request->pasien_id,
                        MasterUnit::RADIOLOGI_ID,
                        $request 
                    );
                    
                    $masterTarif  = MasterTindakan::findOrFail($request->teknik_radiologi_id);
                    
                    $LogTindakanId  = LogTindakan::create(
                        [ 
                            'log_pendaftaran_id' => $request->log_pendaftaran_id,
                            'log_type'          => 'Radiologi',
                            'log_table'         => 'log_radiologi',
                            'tindakan_id'       => $request->teknik_radiologi_id,
                            'log_id'            => $riwayatPasien->log_id,
                            'pasien_id'         => $request->pasien_id,
                            'tarif_jenis_id'    => 5,
                            'keterangan'        => $request->description,
                            'kode_tindakan'     => $masterTarif->kode_tindakan, 
                            'nama_tindakan'     => $masterTarif->tindakan, 
                            'nama_tarif_jenis'  => 'Tarif Radiologi',
                            'fixed_cost'        => $masterTarif->harga,
                            'variable_cost'     => 0,
                            'total_cost'        => 0,  
                            'laba'              => 0, 
                            'harga_jual'        => 0, 
                            'jasa_medis'        => 0,  
                            'tarif'             => 0,
                            'tarif_pembulatan'  => $masterTarif->harga, 
                            'user_id'           => Auth::user()->id
                        ]
                    );
                    break;
                case MasterUnit::RAWAT_INAP:
                    $riwayatPasien = $rawatInapService->createRawatInap(
                        $request->log_pendaftaran_id,
                        Auth::user()->id,
                        $request->pasien_id,
                        MasterUnit::RAWAT_INAP,
                        $request
                    );

                    break;
                default:
                    $riwayatPasien = $pendaftaranService->createUnitLog(
                        $request->log_pendaftaran_id,
                        Auth::user()->id,
                        $request->pasien_id,
                        $request->unit_id,
                        $request
                    );
            }

            if (isset($riwayatPasien)) {
                $rujukanRepository->create(
                    $request->riwayat_pasien_asal_id,
                    $riwayatPasien->id,
                    Auth::user()->id,
                    $request->description
                );
            }
            
            DB::commit();
            $response   = array(
                'status'        => true,
                'message'       => 'Simpan Transaksi Sukses',
                'note'          => ''
            );
        } catch (\Exception $exception) {
            DB::rollback();
            $response = array(
                'status'        => false,
                'message'       => 'Simpan data gagal.',
                'note'          => $exception->getMessage(),
            );
        }

        return response()->json($response);
    }
}
