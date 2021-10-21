<?php

namespace App\Http\Controllers;

use App\Http\Responses\LabDentalFormResponse;
use App\LogLabDental;
use App\LogPendaftaran;
use App\MasterUnit;
use App\Models\LogType;
use App\Repositories\LogLabDentalRepository;
use App\RiwayatPasien;
use Illuminate\Http\Request;

class LabDentalController extends Controller
{
    public function detailLabDental($id, LogLabDentalRepository $logLabDentalRepository)
    {
        $logLabDental       = LogLabDental::where('id', '=', $id)->firstOrFail();
        $logPendaftaran     = LogPendaftaran::where('id', '=', $logLabDental->log_pendaftaran_id)->first();
        $riwayatPasien      = RiwayatPasien::where('log_pendaftaran_id', '=', $logPendaftaran->id)->first();

        $checkUnitTerpakai  = RiwayatPasien::where('log_pendaftaran_id', '=', $logPendaftaran->id)->get('unit_id')->pluck('unit_id');
        $response = new LabDentalFormResponse(
            $logLabDentalRepository->get($id),
            $riwayatPasien
        );
        $form[] = $response->toView();
        return view('pages.lab_dental.lab_dental_detail', compact('form', 'riwayatPasien', 'logPendaftaran', 'logLabDental'));
    }

    public function update(Request $request)
    {
        $labDentalId = $request->lab_dental_id;
        $information = array_filter($request->all());
        $log_pendaftaran_id = $request->log_pendaftaran_id;
        unset($information['_token']);
        unset($information['_method']);
        unset($information['lab_dental_id']);
        dd($information);
    }
}
