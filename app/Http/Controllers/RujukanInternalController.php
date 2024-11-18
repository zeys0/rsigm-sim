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
use Auth;
use DB;
use Spipu\Html2Pdf\Html2Pdf;


class RujukanInternalController extends Controller
{

    public function create(Request $request)
    {

        LogRujukanInternal::create(
            [
                "pasien_id" => $request->pasien_id,
                "riwayat_pasien_asal_id" => $request->riwayat_pasien_asal_id,
                "riwayat_pasien_tujuan_id" => $request->riwayat_pasien_tujuan_id,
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

        $icd10s = $request->icd10s;
        foreach ($icd10s as $icd10) {
            LogRujukanInternalIcd10::create(
                [
                'log_rujukan_internal_id' => $request->id,
                'icd10_id' => $icd10['icd10_id'],
                'kode_icd10' => $icd10['kode_icd10'],
                'nama_icd10' => $icd10['nama_icd10'],
                'tipe_icd10' => $icd10['tipe_icd10'],
                ]
            );
        }

        $response = array(
            "status"    => true,
            "message"   => "Simpan data sukses.",
            "note"      => ""
        );

        return response()->json($response);
    }


    public function update(Request $request)
    {
        $rujukan = LogRujukanEksternal::find($request->rujukan_id);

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
