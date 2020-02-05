<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\LogRujukanEksternal;
use App\Pasien;
use App\Karyawan;
use App\Users;
use App\RiwayatPasien;
use App\LogPendaftaran;
use Auth;
use DB;
use Spipu\Html2Pdf\Html2Pdf;

class RujukanEksternalController extends Controller
{

    public function index()
    {
        // return view('pages.rujukan.form_rujukan_eksternal');
        return view('pages.rujukan.data_rujukan_eksternal');
    }

    public function add()
    {

        return view('pages.rujukan.form_rujukan_eksternal');
        // return view('pages.rujukan.data_rujukan_eksternal');
    }

    public function show($id)
    {
        $logPendaftaran = LogPendaftaran::where('id', '=', $id)->firstOrFail();
        return view('pages.rujukan.form_rujukan_eksternal', compact('logPendaftaran'));
    }

    public function edit($id)
    {
        // $logRujukanEksternal = LogRujukanEksternal::where('log_rujukan_eksternal.id', '=', $id);
        $logRujukanEksternal = LogRujukanEksternal::find($id);
        $logPendaftaran = LogPendaftaran::with('pasien')->find($logRujukanEksternal->log_pendaftaran_id);
        $information = json_decode($logRujukanEksternal->information);
        // dd($information);
        $monitoring = $information->monitoring_list;
        // dd($monitoring);
        $dataPasien = Pasien::find($logRujukanEksternal->pasien_id);
        $dataDokter = Karyawan::find($logRujukanEksternal->dokter_id);
        $dataPerawat = Users::find($logRujukanEksternal->user_id);

        return view('pages.rujukan.edit_rujukan_eksternal', compact('logRujukanEksternal', 'information', 'dataPasien', 'dataPerawat', 'monitoring', 'dataDokter', 'logPendaftaran'));
    }

    public function create(Request $request)
    {

        $monitoring     = array();
        if (isset($request->status_transfer)) {
            for ($i = 0; $i < count($request->status_transfer); $i++) {
                $monitoring[]   = array(
                    "status_transfer"   => $request->status_transfer[$i],
                    "keadaan_umum"      => $request->keadaan_umum[$i],
                    "td"                => $request->td[$i],
                    "nadi"              => $request->nadi[$i],
                    "pernapasan"        => $request->pernapasan[$i],
                    "suhu"              => $request->suhu[$i],
                    "nyeri"             => $request->nyeri[$i],
                    "spo2"              => $request->spo2[$i],
                    "keterangan"        => $request->keterangan[$i]
                );
            }
        }

        $information = array(
            "alasan_rujukan"                => $request->alasan_rujukan,
            "atas_rekomendasi_rujukan"      => $request->atas_rekomendasi_rujukan,
            "kategori_rujukan"              => $request->kategori_rujukan,
            "pendamping_rujukan"            => $request->pendamping_rujukan,
            "kompetensi_pendamping_rujukan" => $request->kompetensi_pendamping_rujukan,
            "indikasi_medis"                => $request->indikasi_medis,
            "riwayat_penyakit"              => $request->riwayat_penyakit,
            "riwayat_alergi"                => $request->riwayat_alergi,
            "diagnosa"                      => $request->diagnosa,
            "tindakan"                      => $request->tindakan,
            "obat"                          => $request->obat,
            "cairan"                        => $request->cairan,
            "catatan_tambahan"              => $request->catatan_tambahan,
            "monitoring_list"               => $monitoring
        );

        LogRujukanEksternal::create(
            [
                "faskes_tujuan"             => $request->faskes_tujuan,
                "log_pendaftaran_id"        => $request->log_pendaftaran_id,
                "dokter_id"                 => $request->dokter_id,
                "datetime"                  => date('Y-m-d H:i:s', strtotime($request->tanggal_rujukan)),
                "pasien_id"                 => $request->pasien_id,
                "information"               => json_encode($information),
                "user_id"                   => Auth::user()->id
            ]
        );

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
        // $lastMonitoring = json_decode($rujukan->information);
        // $currentMonitoring     = $lastMonitoring->monitoring_list;

        if (isset($request->status_transfer)) {
            for ($i = 0; $i < count($request->status_transfer); $i++) {
                $monitoring[]   = array(
                    "status_transfer"   => $request->status_transfer[$i],
                    "keadaan_umum"      => $request->keadaan_umum[$i],
                    "td"                => $request->td[$i],
                    "nadi"              => $request->nadi[$i],
                    "pernapasan"        => $request->pernapasan[$i],
                    "suhu"              => $request->suhu[$i],
                    "nyeri"             => $request->nyeri[$i],
                    "spo2"              => $request->spo2[$i],
                    "keterangan"        => $request->keterangan[$i]
                );
            }
        } else {
            $monitoring = array();
        }

        $information = array(
            "alasan_rujukan"                => $request->alasan_rujukan,
            "atas_rekomendasi_rujukan"      => $request->atas_rekomendasi_rujukan,
            "kategori_rujukan"              => $request->kategori_rujukan,
            "pendamping_rujukan"            => $request->pendamping_rujukan,
            "kompetensi_pendamping_rujukan" => $request->kompetensi_pendamping_rujukan,
            "indikasi_medis"                => $request->indikasi_medis,
            "riwayat_penyakit"              => $request->riwayat_penyakit,
            "riwayat_alergi"                => $request->riwayat_alergi,
            "diagnosa"                      => $request->diagnosa,
            "tindakan"                      => $request->tindakan,
            "obat"                          => $request->obat,
            "cairan"                        => $request->cairan,
            "catatan_tambahan"              => $request->catatan_tambahan,
            "monitoring_list"               => $monitoring
        );

        if (isset($request->pasien_id)) {
            $rujukan->pasien_id                = $request->pasien_id;
        } else {
            $rujukan->faskes_tujuan            = $request->faskes_tujuan;
            $rujukan->datetime                 = date('Y-m-d H:i:s', strtotime($request->tanggal_rujukan));
            $rujukan->information              = json_encode($information);
            $rujukan->user_id                  = Auth::user()->id;
        }

        if (isset($request->dokter_id)) {
            $rujukan->dokter_id                = $request->dokter_id;
        }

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
        $data['data']       = LogRujukanEksternal::where('id', '=', $request->id)->first();
        // dd($data['data']->information);
        $data['dataDetail'] = json_decode($data['data']->information);
        $content        = view('pages.rujukan.pdf_rujukan_eksternal', $data)->render();
        $html2pdf       = new Html2Pdf('P', 'A4', 'en');
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }

    public function printPDFpengantar(Request $request)
    {
        $data['data']       = LogRujukanEksternal::where('id', '=', $request->id)->first();
        // dd($data['data']->information);
        $data['dataDetail'] = json_decode($data['data']->information);
        $content        = view('pages.rujukan.pdf_pengantar_rujukan_eksternal', $data)->render();
        $html2pdf       = new Html2Pdf('P', 'F4', 'en');
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }
}
