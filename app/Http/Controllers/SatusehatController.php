<?php

namespace App\Http\Controllers;

use App\LogResponBundleSatuSehat;
use App\SatuSehat;
use App\Repositories\SatuSehatRepository;
use App\Repositories\LogResponseBundleSatuSehatRepository;
use App\Services\DatatableService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuSehatController extends Controller
{
    public function index()
    {
        $data['app'] = $this->app;
        return view('pages.satusehat.form_satu_sehat', $data);
    }

    public function updateWaktuMulai($uuid)
    {
        $this->satuSehatRepository        = new SatuSehatRepository;
        $waktuDatang = Carbon::now()->toIso8601String();

        try {
            DB::beginTransaction();
            $this->satuSehatRepository->updateWaktuMulai(
                $uuid,
                $waktuDatang,
            );

            DB::commit();
            $response = [
                'status' => true,
                'message' => 'Form rekam medis pasien siap diisi'
            ];
        } catch (\Exception $e) {
            DB::rollback();
            $response = [
                'status' => false,
                'message' => 'Ada masalah pada sistem'
            ];
            throw $e;
        }

        return response()->json($response);
    }


    public function getLogSatuSehat()
    {
        return view('pages.satusehat.log_satu_sehat');
    }

    public function getData(Request $request, DatatableService $datatableService, LogResponseBundleSatuSehatRepository $logResponBundleSatuSehat)
    {
        $data = $logResponBundleSatuSehat->getDataLog();
        return $datatableService->logTransaction(
            $data,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

}
