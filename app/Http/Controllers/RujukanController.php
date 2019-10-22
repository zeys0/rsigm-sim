<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateRujukanRequest;
use App\Repositories\RujukanRepository;
use App\Services\IgdService;
use App\Services\OralScreeningService;
use App\Services\PendaftaranService;
use Auth;
use DB;

class RujukanController extends Controller
{
    
    public function createRujukan(
        CreateRujukanRequest $request,
        IgdService $igdService,
        OralScreeningService $oralScreeningService,
        PendaftaranService $pendaftaranService,
        RujukanRepository $rujukanRepository
    ) {
        DB::beginTransaction();
        try {
            switch ($request->master_unit) {
                case 'IGD':
                    $riwayatPasien = $igdService->createLogIgd(
                        $request->log_pendaftaran_id,
                        'Dental',
                        Auth::user()->id,
                        $request->pasien_id,
                        ''
                    );
                    break;
                case 'Oral Screening':
                    $riwayatPasien = $oralScreeningService->createOralScreening(
                        $request->log_pendaftaran_id,
                        Auth::user()->id,
                        $request->pasien_id
                    );
                    break;
                case 'Radiologi':
                    $request->teknik_radiologi_id = 4;
                    $riwayatPasien = $pendaftaranService->createUnitLog(
                        $request->log_pendaftaran_id,
                        Auth::user()->id,
                        $request->pasien_id,
                        PendaftaranService::UNIT_RADIOLOGI,
                        $request
                    );
                    break;
                default:
                    # code...
                    break;
            }

            if (isset($riwayatPasien)) {
                $rujukanRepository->create(
                    $request->riwayat_pasien_asal_id,
                    $riwayatPasien->id,
                    $request->dokter_id,
                    Auth::user()->id,
                    $request->description
                );
            }

            DB::commit();
            $response   = array(
                'status'        => true,
                'message'       => 'Simpan Transaksi Sukses',
                'id'            => '',
                'note'          => ''
            );
        } catch (\Exception $exception) {
            DB::rollback();
            $response = array(
                'status'        => false,
                'message'       => 'Simpan data gagal.',
                'id'            => '',
                'note'          => $exception->getMessage(),
            );
        }

        return response()->json($response);
    }
}
