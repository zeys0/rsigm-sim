<?php

namespace App\Http\Controllers;

use App\Services\DatatableService;
use Illuminate\Http\Request;
use App\Pasien;
use App\LogOralScreening;
use App\MasterInstalasi;
use App\Services\OralScreeningService;
use App\Repositories\LogOralScreeningRepository;
use App\Karyawan;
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

    public function report()
    {
        return view('pages.oral_screening.report_oral_screening');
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
            '>=', date('Y-m-d', strtotime($request->tanggal_awal))
        )
            ->where(
                DB::raw('LEFT(`log_oral_screening`.`datetime`, 10)'),
                '<=', date('Y-m-d', strtotime($request->tanggal_akhir))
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

    public function list(Request $request, DatatableService $datatableService, LogOralScreeningRepository $logOralScreeningRepository)
    {

        $data = $logOralScreeningRepository->getInRangeWithStatusFilter($request->tanggal_awal, $request->tanggal_akhir, $request->status_finalisasi, $request->filter_pasien);

        return $datatableService->logTransaction(
            $data,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    public function update(Request $request, OralScreeningService $oralScreeningService)
    {
        // $validatePemeirksaanFisik = $oralScreeningService->validatePemeriksaanFisik($request);
        // if ($validatePemeirksaanFisik['error']) {
        //     return response()->json(
        //         [
        //             'status' => false,
        //             'message' => 'Yang terhormat DPJP / Perawat, kolom di bawah ini wajib diisi',
        //             'notes' => $validatePemeirksaanFisik['detail'],
        //         ]
        //     );
        // }

        $result = $oralScreeningService->update($request);

        if($result['status'] == false) {
            $response = array(
                'status'    => false,
                'message'   => 'Update data gagal.',
                'notes'      => $result['message'],
                'errors'      => $result['errors'],
            );
        } else {
            $response = array(
                'status'    => true,
                'message'   => 'Update data sukses.',
                'notes'      => '',
            );
        }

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
        $data_pasien = Pasien::select('id', 'nama')
            ->where('deleted_at', '=', null)
            ->where(DB::raw('UPPER(nama)'), 'like', '%' . strtoupper($request->q) . '%')
            ->limit($request->page)
            ->get()
            ->toArray();

        foreach ($data_pasien as $option) {
            $data[] = [
                'id' => $option['id'],
                'text' => $option['nama'],
            ];
        }

        return response()->json($data);
    }

    public function dataDokterSelectOption(Request $request)
    {
        $data_dokter_select_option = Karyawan::select('id', 'name')
            ->where('deleted_at', '=', null)
            ->where(DB::raw('UPPER(name)'), 'like', '%' . strtoupper($request->q) . '%')
            ->where('tipe', 'dokter')
            ->limit($request->page)
            ->get()
            ->toArray();

        foreach ($data_dokter_select_option as $option) {
            $data[] = [
                'id' => $option['id'],
                'text' => $option['name'],
            ];
        }

        return response()->json($data);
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

    public function cetakOralScreening($id, OralScreeningService $oralScreeningService)
    {
        $data['data'] = $oralScreeningService->cetakOralScreening($id);
        $data['information'] = json_decode($data['data']->information, true);
        $data['data']->printDate = date('d-m-Y');
        $data['data']->printedBy = Auth()->user()->name;
        $format = file_get_contents(base_path("etc/forms/Oral-Screening-" . $data['data']->tipe_pasien ."-4-print-pdf.json"));
        $data['format'] = json_decode($format, true);
        $content = view('pages.printTemplate.' . 'print_detail_oral_screening_' . $data['data']->tipe_pasien, $data)->render();
        $html2pdf = new Html2Pdf('P', 'A4', 'en');
        if (ob_get_contents()) ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output('oral-screening-' . $data['data']->id . '.pdf');
    }
}
