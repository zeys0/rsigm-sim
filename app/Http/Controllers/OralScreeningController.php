<?php

namespace App\Http\Controllers;

use App\Services\DatatableService;
use Illuminate\Http\Request;
use App\Pasien;
use App\LogOralScreening;
use App\MasterInstalasi;
use App\Services\OralScreeningService;
use App\Repositories\LogOralScreeningRepository;
use DB;
use App\RiwayatPasien;
use Spipu\Html2Pdf\Html2Pdf;

class OralScreeningController extends Controller
{
    public function index()
    {
        $data['app'] = $this->app;

        return view('pages.oral_screening.antrian_oral_screening', $data);
    }

    public function formOralScreening(Request $request)
    {
        $data['instalasi']          = MasterInstalasi::get();
        $data['dataOralScreening']  = LogOralScreening::where('id', '=', $request->id)->first();
        $data['information']        = json_decode($data['dataOralScreening']->information);

        return view('pages.oral_screening.form_oral_screening', $data);
    }

    public function dataOralScreening(Request $request, DatatableService $datatableService)
    {
        $data = LogOralScreening::where(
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

        return $datatableService->logTransaction(
            $data,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    public function listAntrian(Request $request, DatatableService $datatableService, LogOralScreeningRepository $logOralScreeningRepository)
    {
        if ($request->status_finalisasi == "All") {
            $data = $logOralScreeningRepository->getByDate();
        } else {
            $data = $logOralScreeningRepository->getByDateWithStatus($request->status_finalisasi);
        }

        return $datatableService->logTransaction(
            $data,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    public function update(Request $request, OralScreeningService $oralScreeningService)
    {
        $oralScreeningService->update($request);
        $response = array(
            'status'    => true,
            'message'   => 'Update data sukses.',
            'note'      => '',
        );

        return response()->json($response);
    }

    public function updateOdontogram(Request $request)
    {
        DB::beginTransaction();
        try {
            $oralScreeningInformation = array();
            $element    = $request->element;
            $sisi       = $request->sisi;
            $diagnosa   = $request->diagnosa;
            $tindakan   = $request->tindakan;

            for ($i = 0; $i < count($element); $i++) {
                $oralScreeningInformation[] = array(
                    'element'   => $element[$i],
                    'sisi'      => $sisi[$i],
                    'diagnosa'  => $diagnosa[$i],
                    'tindakan'  => $tindakan[$i]
                );
            }

            LogOralScreening::where('id', '=', $request->log_id)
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
            ->where(DB::raw('UPPER(nama)'), 'like', '%' . strtoupper($request->q) . '%')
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
            ->where(DB::raw('UPPER(nm)'), 'like', '%' . strtoupper($request->q) . '%')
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

    public function testSvgPdf()
    {
        $data['riwayatPasien']       = RiwayatPasien::first();
        $content        = view('test_odontogram', $data)->render();
        $html2pdf       = new Html2Pdf('P', 'F4', 'en');
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }
}
