<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Pasien;
use App\LogRawatInap;
use App\MasterInstalasi;
use DB;
use Datatables;

class RawatInapController extends Controller
{
    public function index()
    {
        $data['app'] = $this->app;

        return view('pages.rawat_inap.transaction_rawat_inap', $data);
    }

    public function formRawatInap(Request $request)
    {
        $data['instalasi']      = MasterInstalasi::get();
        $data['dataRawatInap']  = LogRawatInap::where('id', '=', $request->id)->first();
        $data['information']    = json_decode($data['dataRawatInap']->information);

        return view('pages.rawat_inap.form_rawat_inap', $data);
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

    public function dataDetailPasien(Request $request)
    {
        $dataDetailPasien = Pasien::where('id', '=', $request->id)->first();

        return response()->json($dataDetailPasien);
    }

    public function dataPasienSelectOption(Request $request)
    {
        $dataPasienSelectOption = Pasien::select('id', 'nama', 'alamat', 'tanggal_lahir', 'telp', 'nomor_rm')
            ->where('deleted_at', '=', null)
            ->where(DB::raw('UPPER(nama)'), 'like', '%'.strtoupper($request->q).'%')
            ->offset(0)
            ->limit($request->page)
            ->get();

        $resultPasienSelectOption = array(
            'total_count' => 0,
            'incomplete_results' => true,
            'items' => $dataPasienSelectOption,
        );

        return response()->json($resultPasienSelectOption);
    }

    public function dataDokterSelectOption(Request $request)
    {
        $data_dokter_select_option = M_peg::select('id', 'nm')
            ->where('del', '=', false)
            ->where(DB::raw('UPPER(nm)'), 'like', '%'.strtoupper($request->q).'%')
            ->offset(0)
            ->limit($request->page)
            ->get();
        $result_dokter_select_option = array(
          'total_count' => 0,
          'incomplete_results' => true,
          'items' => $data_dokter_select_option,
        );

        return response()->json($result_dokter_select_option);
    }
}
