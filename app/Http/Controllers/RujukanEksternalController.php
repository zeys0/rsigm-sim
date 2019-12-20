<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\LogRujukanEksternal;
use Auth;
use DB;

class RujukanEksternalController extends Controller
{

    public function index() 
    {
        return view('pages.rujukan.form_rujukan_eksternal');
    }

    public function create(Request $request) 
    {
        if (isset($request->status_transfer)) {
            $monitoring     = array();
            for ($i=0; $i < count($request->status_transfer); $i++) { 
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
                "datetime"                  => date('Y-m-d H:i:s', strtotime($request->tanggal_rujukan)),
                "pasien_id"                 => $request->pasien_id,
                "information"               => json_encode($information),
                "user_id"                   => Auth::user()->id
            ]
        );

        $response = array(
            "status"    => TRUE,
            "message"   => "Simpan data sukses.",
            "note"      => ""
        );

        return response()->json($response);
    }
}
