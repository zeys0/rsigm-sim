<?php

namespace App\Http\Controllers;

use App\SatuSehat;
use App\Repositories\SatuSehatRepository;
use Carbon\Carbon;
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

}
