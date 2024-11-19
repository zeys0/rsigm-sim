<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\LogRujukanInternal;
use App\LogRujukanInternalIcd10;
use App\Pasien;
use App\Karyawan;
use App\Users;
use App\RiwayatPasien;
use App\LogPendaftaran;
use App\Rujukan;
use App\MasterUnit;
use App\Services\PendaftaranService;
use App\Repositories\RujukanRepository;
use Auth;
use Spipu\Html2Pdf\Html2Pdf;
use Illuminate\Support\Facades\DB;


class RujukanInternalController extends Controller
{

    public function create(Request $request, RujukanRepository $rujukanRepository, PendaftaranService $pendaftaranService)
    {
        try {
            DB::beginTransaction();

            $riwayatPasien = $pendaftaranService->createUnitLog(
                $request->log_pendaftaran_id,
                Auth::user()->id,
                $request->pasien_id,
                $request->unit_id,
                $request
            );

            if (isset($riwayatPasien)) {
                $rujukanRepository->create(
                    $request->riwayat_pasien_asal_id,
                    $riwayatPasien->id,
                    Auth::user()->id,
                    $request->description
                );
            }

            $rujukanInternal = LogRujukanInternal::create(
                [
                    "pasien_id" => $request->pasien_id,
                    "riwayat_pasien_asal_id" => $request->riwayat_pasien_asal_id,
                    "riwayat_pasien_tujuan_id" =>  $riwayatPasien->id,
                    "dokter_perujuk" => $request->dokter_asal_id,
                    "dokter_kondultan" => $request->dokter_tujuan_id,
                    "user_id" => Auth::id(),
                    "status_rujukan" => $request->status_rujukan,
                    "keperluan_rujukan" => $request->keperluan_rujukan,
                    "anamnesa_rujukan" => $request->anamnesa_rujukan,
                    "intruksi_rujukan" => $request->intruksi_rujukan,
                    "jawaban_konsultasi" => $request->jawaban_konsultasi,
                ]
            );

            if (isset($request->icd10id) && count($request->icd10id) > 0) {
                for ($index = 0; $index < count($request->icd10id); $index++) {
                    LogRujukanInternalIcd10::create(
                        [
                            'log_rujukan_internal_id' => $rujukanInternal->id,
                            'icd10_id' => $request->icd10id[$index],
                            'kode_icd10' => $request->icd10kode[$index],
                            'nama_icd10' => $request->icd10nama[$index],
                            'tipe_icd10' => $request->icd10tipe[$index],
                        ]
                    );
                }
            }
            DB::commit();
            $response = array(
                "status"    => true,
                "message"   => "Simpan data sukses.",
                "note"      => ""
            );

        } catch (\Exception $exception) {
            $response = array(
                'status'        => false,
                'message'       => 'Simpan data gagal.',
                'note'          => $exception->getMessage(),
            );
        }
        return response()->json($response);
    }

    public function show($id, RujukanRepository $rujukanRepository)
    {
        try{
            $rujukan = LogRujukanInternal::where('riwayat_pasien_asal_id', '=', $id)->firstOrFail();
            $icd10 = LogRujukanInternalIcd10::where('log_rujukan_internal_id', '=', $rujukan->id)->get();
            $keterangan = Rujukan::where('riwayat_pasien_asal_id', '=', $id)->firstOrFail();
            $riwayat = RiwayatPasien::where('id', '=', $id)->firstOrFail();
            $namaUnit = MasterUnit::where('id', '=', $riwayat->unit_id)->firstOrFail();

            $response = array(
                'status'        => true,
                'message'       => 'Rujukan Internal dan ICD10 berhasil ditemukan.',
                'data'          => array(
                    'rujukan_internal' => $rujukan,
                    'icd10' => $icd10,
                    'keterangan' => $keterangan,
                    'rujukan_ke' => $namaUnit
                )
            );
        } catch (\Exception $exception){
            $response = array(
                'status'        => false,
                'message'       => 'Gagal menemukan Rujukan Internal dan ICD10.',
                'note'          => $exception->getMessage(),
            );
        }
        return response()->json($response);
    }


    public function update(Request $request)
    {
        $rujukan = LogRujukanInternal::find($request->rujukan_id);

        $rujukan->update(
            [
            "pasien_id" => $request->pasien_id,
            "riwayat_pasien_asal_id" => $request->riwayat_pasien_asal_id,
            "riwayat_pasien_tujuan_id" => $request->riwayat_pasien_tujuan_id,
            "dokter_perujuk" => $request->dokter_perujuk,
            "dokter_kondultan" => $request->dokter_kondultan,
            "user_id" => Auth::id(),
            "status_rujukan" => $request->status_rujukan,
            "keperluan_rujukan" => $request->keperluan_rujukan,
            "anamnesa_rujukan" => $request->anamnesa_rujukan,
            "intruksi_rujukan" => $request->intruksi_rujukan,
            "jawaban_konsultasi" => $request->jawaban_konsultasi,
            ]
        );

        $rujukan->save();

        $response = array(
            "status"    => true,
            "message"   => "Simpan data sukses.",
            "note"      => ""
        );

        return response()->json($response);
    }

    public function printPdf(Request $request)
    {
        $data['data']       = LogRujukanInternal::where('id', '=', $request->id)->first();
        $data['dataDetail'] = json_decode($data['data']->information);
        $content        = view('pages.rujukan.pdf_rujukan_eksternal', $data)->render();
        $html2pdf       = new Html2Pdf('P', 'A4', 'en');
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }

    public function printPDFpengantar(Request $request)
    {
        $data['data']       = LogRujukanInternal::where('id', '=', $request->id)->first();
        $data['dataDetail'] = json_decode($data['data']->information);
        $content        = view('pages.rujukan.pdf_pengantar_rujukan_eksternal', $data)->render();
        $html2pdf       = new Html2Pdf('P', 'F4', 'en');
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }
}
