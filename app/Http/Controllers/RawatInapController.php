<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Pasien;
use App\LogRawatInap;
use App\MasterInstalasi;
use DB;
use Datatables;
use Kamar;
use DafaultTerapiGigi;

class RawatInapController extends Controller
{
    public function index()
    {
        $data['app'] = $this->app;

        return view('pages.rawat_inap.transaction_rawat_inap', $data);
    }

    public function formRawatInap(Request $request)
    {
        $instalasi      = MasterInstalasi::get();
        $dataRawatInap  = LogRawatInap::where('id', '=', $request->id)->first();
        $information    = json_decode($data['dataRawatInap']->information);
        $kamarList      = Kamar::get();

        return view('pages.rawat_inap.form_rawat_inap', compact('instalasi', 'dataRawatInap', 'informasi', 'kamarList'));
    }

    public function dataRawatInap(Request $request, DatatableService $datatableService)
    {
        $data = LogRawatInap::where(
            DB::raw('LEFT(`log_oral_screening`.`datetime`, 10)'),
            '>=',
            date(
                'Y-m-d',
                strtotime($request->tanggal_awal)
            )
        )
        ->where(
            DB::raw('LEFT(`log_oral_screening`.`datetime`, 10)'),
            '<=',
            date(
                'Y-m-d',
                strtotime($request->tanggal_akhir)
            )
        )
        ->with('pasien')
        ->with('pendaftaran:id,nomor_pendaftaran');

        return $datatableService->logTransaction($data, function($datum) {
            return url('/pendaftaran/'.$datum->log_pendaftaran_id);
        });
    }

    public function updateRawatInap(Request $request)
    {
        DB::beginTransaction();
        try {
            $oralScreeningInformation = array();
            $element    = $request->element;
            $sisi       = $request->sisi;
            $diagnosa   = $request->diagnosa;
            $tindakan   = $request->tindakan;

            for ($i=0; $i < count($element); $i++) { 
                $oralScreeningInformation[] = array(
                    'element'   => $element[$i],
                    'sisi'      => $sisi[$i],
                    'diagnosa'  => $diagnosa[$i],
                    'tindakan'  => $tindakan[$i]
                );
            }

            LogRawatInap::where('id', '=', $request->log_id)
                ->update(
                    [
                        'information' => json_encode($oralScreeningInformation),
                    ]
                );
            DB::commit();
            // all good
            $response = array(
                'status' => true,
                'message' => 'Create data sukses.',
                'note' => '',
            );
        } catch (\Exception $e) {
            DB::rollback();
            // something went wrong
            $response = array(
                'status' => false,
                'message' => 'Create data gagal.',
                'note' => $e->getMessage(),
            );
        }

        return response()->json($response);
    }
}
