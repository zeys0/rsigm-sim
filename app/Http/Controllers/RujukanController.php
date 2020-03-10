<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateRujukanRequest;
use App\MasterUnit;
use App\Repositories\RujukanRepository;
use App\Services\IgdService;
use App\Services\OralScreeningService;
use App\Services\PendaftaranService;
use App\Services\RawatInapService;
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
        RawatInapService $rawatInapService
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
                    // dd($riwayatPasien);
                    break;
                case MasterUnit::RADIOLOGI_ID:
                    $request->teknik_radiologi_id = 4;
                    $riwayatPasien = $pendaftaranService->createUnitLog(
                        $request->log_pendaftaran_id,
                        Auth::user()->id,
                        $request->pasien_id,
                        MasterUnit::RADIOLOGI_ID,
                        $request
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
            // dd($riwayatPasien);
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
