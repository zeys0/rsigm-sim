<?php

namespace App\Services;

use App\Repositories\CompositionRepository;
use App\Repositories\ObservationRepository;
use App\Repositories\ProcedureRepository;
use App\SatuSehatOrganisasi;
use App\Repositories\SatuSehatOrganisasiRepository;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    public function createObservation(Request $request)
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

    public function createComposition(Request $request)
    {
        DB::beginTransaction();
        try {
            $this->compositionRepository->create(
                $request->text_diet ?? 'text diet',
                $request->status_text_diet ?? 'additional',
                $request->status_diet ?? '',
                $request->log_pendaftaran_id
            );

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

    public function createProcedure(Request $request)
    {
        DB::beginTransaction();
        try {
            // if ($request->status_diagnostic) {
                // $this->procedureRepository->create(
                //     $request->status_diagnostic,
                //     $request->log_pendaftaran_id
                // );
            // }
            // Default to 'completed' for now
            $this->procedureRepository->create(
                'completed',
                $request->log_pendaftaran_id
            );
            DB::commit();
            $res = [
                'status' => true,
                'icon' => 'success',
                'title' => 'Berhasil',
                'message' => 'Prosedur berhasil ditambahkan',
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
}
