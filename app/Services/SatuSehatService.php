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
            if($request->nadi && $request->status_nadi || true) {
                $this->observationRepository->create(
                    'nadi',
                    $request->value ?? 90,
                    $request->status ?? 'final',
                    $request->log_pendaftaran_id
                );
            }
            if($request->pernafasan && $request->status_pernafasan || true) {
                $this->observationRepository->create(
                    'pernafasan',
                    $request->value ?? 90,
                    $request->status ?? 'final',
                    $request->log_pendaftaran_id
                );
            }
            if($request->sistole && $request->status_sistole || true) {
                $this->observationRepository->create(
                    'sistole',
                    $request->value ?? 90,
                    $request->status ?? 'final',
                    $request->log_pendaftaran_id
                );
            }
            if($request->diastole && $request->status_diastole || true) {
                $this->observationRepository->create(
                    'diastole',
                    $request->value ?? 90,
                    $request->status ?? 'final',
                    $request->log_pendaftaran_id
                );
            }
            if($request->suhu && $request->status_suhu || true) {
                $this->observationRepository->create(
                    'suhu',
                    $request->value ?? 36,
                    $request->status ?? 'final',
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
                $request->status ?? 'final',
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
            if ($request->status_diagnostic || true) {
                $this->procedureRepository->create(
                    $request->status_diagnostic ?? 'completed',
                    $request->log_pendaftaran_id
                );

            }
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
