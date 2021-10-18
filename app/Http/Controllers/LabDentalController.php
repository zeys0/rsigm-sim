<?php

namespace App\Http\Controllers;

use App\Http\Responses\LabDentalFormResponse;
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
        $logPendaftaran     = LogPendaftaran::where('id', '=', 1246)->firstOrFail();
        $dataLog            = [];
        $dataLogId          = [];
        $dataLog[1246]       = 'Pendaftaran';
        $dataLogId[]        = 1246;

        $checkUnitTerpakai  = RiwayatPasien::where('log_pendaftaran_id', '=', 1246)->get('unit_id')->pluck('unit_id');
        $unitList           = MasterUnit::where('deleted_at', '=', null)->whereNotIn('id', $checkUnitTerpakai)->where('rujukan', '=', 'Aktif')->get();

        $form               = [];
        $riwayatPasienList  = [];

        foreach ($logPendaftaran->riwayat_pasien as $riwayatPasien) {
            switch ($riwayatPasien->log_type) {
                case LogType::LAB_DENTAL:
                    $dataSpesialis['nama'] = $riwayatPasien->master_unit->unit;
                    $response = new LabDentalFormResponse(
                        $logLabDentalRepository->get($id),
                        $riwayatPasien
                    );
                    $dataLog[$riwayatPasien->log_id] = $riwayatPasien->log_type . ' - ' . MasterUnit::where('id', '=', $riwayatPasien->unit_id)->first()->unit;
                    $dataLogId[] = $riwayatPasien->log_id;
                    $form[] = $response->toView();
                    $riwayatPasienList[] = $riwayatPasien;
                default:
                    // Nothing
            }
        }
        return view('pages.lab_dental.lab_dental_detail', compact('form', 'riwayatPasienList', 'unitList', 'logPendaftaran'));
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
