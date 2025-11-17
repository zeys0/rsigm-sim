<?php

namespace App\Services;

use App\LogOralScreening;
use App\LogRekamMedis;
use App\Repositories\CompositionRepository;
use App\Repositories\ObservationRepository;
use App\Repositories\ProcedureRepository;
use App\RiwayatPasien;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SatuSehatService
{
    protected $observationRepository;
    protected $compositionRepository;
    protected $procedureRepository;

    public function __construct()
    {
        $this->observationRepository = new ObservationRepository();
        $this->compositionRepository = new CompositionRepository();
        $this->procedureRepository = new ProcedureRepository();
    }

    public function createObservation(int $log_pendaftaran_id)
    {
        $dataRekamMedis = LogRekamMedis::where('log_pendaftaran_id', $log_pendaftaran_id)
            ->where('tipe', 'Pemeriksaan Fisik')
            ->first();

        if ($dataRekamMedis != null) {
            $information = json_decode($dataRekamMedis->information, true);
            if(isset($information['nadi'])) {
                $this->observationRepository->create(
                    'nadi',
                    $information['nadi'],
                    'final',
                    $log_pendaftaran_id
                );
            }
            if(isset($information['pernafasan'])) {
                $this->observationRepository->create(
                    'pernafasan',
                    $information['pernafasan'],
                    'final',
                    $log_pendaftaran_id
                );
            }
            if(isset($information['td'])) {
                $this->observationRepository->create(
                    'sistole',
                    $information['td'],
                    'final',
                    $log_pendaftaran_id
                );
            }
            if(isset($information['sistole'])) {
                $this->observationRepository->create(
                    'sistole',
                    $information['sistole'],
                    'final',
                    $log_pendaftaran_id
                );
            }
            if(isset($information['diastole'])) {
                $this->observationRepository->create(
                    'diastole',
                    $information['diastole'],
                    'final',
                    $log_pendaftaran_id
                );
            }
            if(isset($information['suhu'])) {
                $this->observationRepository->create(
                    'suhu',
                    $information['suhu'],
                    'final',
                    $log_pendaftaran_id
                );
            }
            return true;
        }

        return false;
    }

    public function createObservationOld(Request $request)
    {
        DB::beginTransaction();
        try {
            if($request->nadi && $request->status_nadi) {
                $this->observationRepository->create(
                    'nadi',
                    $request->nadi,
                    $request->status_nadi,
                    $request->log_pendaftaran_id
                );
            }
            if($request->pernafasan && $request->status_pernafasan) {
                $this->observationRepository->create(
                    'pernafasan',
                    $request->pernafasan,
                    $request->status_pernafasan,
                    $request->log_pendaftaran_id
                );
            }
            if($request->sistole && $request->status_sistole) {
                $this->observationRepository->create(
                    'sistole',
                    $request->sistole,
                    $request->status_sistole,
                    $request->log_pendaftaran_id
                );
            }
            if($request->diastole && $request->status_diastole) {
                $this->observationRepository->create(
                    'diastole',
                    $request->diastole,
                    $request->status_diastole,
                    $request->log_pendaftaran_id
                );
            }
            if($request->suhu && $request->status_suhu) {
                $this->observationRepository->create(
                    'suhu',
                    $request->suhu,
                    $request->status_suhu,
                    $request->log_pendaftaran_id
                );
            }

            DB::commit();
            $res = [
                'status' => true,
                'icon' => 'success',
                'title' => 'Berhasil',
                'message' => 'Observasi berhasil ditambahkan',
            ];
        } catch (Exception $e) {
            DB::rollBack();
            $res = [
                'status' => false,
                'icon' => 'error',
                'title' => 'Terjadi Kesalahan Pada Aplikasi',
                'message' => $e->getMessage(),
            ];
        }
        return $res;
    }

    public function createComposition(int $log_pendaftaran_id)
    {
        // Cari data ID Oral Screening dari RiwayatPasien, karena bisa jadi Oral Screening
        // dari data pendaftaran yang lama, karena 1 Oral Screening bisa untuk beberapa pendaftaran

        $getIdOralScreening = RiwayatPasien::where('log_pendaftaran_id', $log_pendaftaran_id)
            ->where('log_type', 'Oral Screening')
            ->first();
        if ($getIdOralScreening == null) {
            Log::info('Oral Screening not found for log_pendaftaran_id: ' . $log_pendaftaran_id);
            return false;
        }
        // Data diet composition dari LogOralScreening
        $dataCompotion = LogOralScreening::where('id', $getIdOralScreening->log_id)
            ->first();

        if ($dataCompotion != null) {
            $information = json_decode($dataCompotion->information, true);
            $compositionCreated = $this->compositionRepository->create(
                $information['text_diet'] ?? 'text diet',
                $information['status_text_diet'] ?? 'additional',
                $information['status_diet'] ?? '',
                $log_pendaftaran_id
            );

            if($compositionCreated) {
                return true;
            }
        }
        return false;
    }

    public function createProcedure(Request $request)
    {
        $procedureCreated = $this->procedureRepository->create(
            'completed',
            $request->log_pendaftaran_id
        );

        Log::info('Procedure Created: ' . json_encode($procedureCreated));

        if (!$procedureCreated) {
            return false;
        }
        return true;
    }
}
