<?php

namespace App\Http\Controllers;

use App\Http\Traits\BpjsTraits;
use Illuminate\Http\Request;
use Datatables;

use App\Services\BpjsVclaimService;

use App\Pasien;
use App\BpjsSep;
use Spipu\Html2Pdf\Html2Pdf;

class BpjsRujukanController extends Controller
{
    use BpjsTraits;
    protected $bpjsVclaimService;

    public function __construct(
        BpjsVclaimService $bpjsVclaimService
    ) {
        $this->bpjsVclaimService = $bpjsVclaimService;
    }

    public function index($idPendaftaran, $idSep)
    {
        return view('pages.bpjs.form_rujukan');
    }

    public function create(Request $request)
    {
        $requestBody = array(
            "request" => array(
                "t_rujukan" => array (
                    "noSep" => $request->sep_rujukan,
                    "tglRujukan" => date('Y-m-d'),
                    "tglRencanaKunjungan" => date('Y-m-d', strtotime($request->tanggal_rujukan)),
                    "ppkDirujuk" => $request->faskes_rujukan,
                    "jnsPelayanan" => $request->pelayanan_rujukan,
                    "catatan" => $request->catatan_rujukan,
                    "diagRujukan" => $request->diagnosa_rujukan,
                    "tipeRujukan" => $request->tipe_rujukan,
                    "poliRujukan" => $request->poli_rujukan,
                    "user" => env('BPJS_CONS_ID')
                )
            )
        );

        $responsePost = $this->requestPostBpjs('Rujukan/2.0/insert', $requestBody);
        $dataApi = Array(
            "requestBody"   => $requestBody,
            "response"      => $responsePost
        );
        // array:2 [
        //     "requestBody" => array:1 [
        //       "request" => array:1 [
        //         "t_rujukan" => array:10 [
        //           "noSep" => "0173R0430422V000004"
        //           "tglRujukan" => "2022-04-01"
        //           "tglRencanaKunjungan" => "2022-04-06"
        //           "ppkDirujuk" => "1101R002"
        //           "jnsPelayanan" => "2"
        //           "catatan" => "Test Buat rujukan keluar"
        //           "diagRujukan" => "I11.9"
        //           "tipeRujukan" => "0"
        //           "poliRujukan" => "BDM"
        //           "user" => "3833"
        //         ]
        //       ]
        //     ]
        //     "response" => array:4 [
        //       "flag" => "BPJS Kesehatan Webservice"
        //       "code" => "200"
        //       "message" => "OK"
        //       "data" => array:1 [
        //         "rujukan" => array:9 [
        //           "noRujukan" => "0173R0430422B000001"
        //           "tglRujukan" => "2022-04-01"
        //           "tglRencanaKunjungan" => "2022-04-06"
        //           "tglBerlakuKunjungan" => "2022-06-30"
        //           "diagnosa" => array:2 [
        //             "kode" => "I11.9"
        //             "nama" => "I11.9 - Hypertensive heart disease without (congestive) heart failure"
        //           ]
        //           "poliTujuan" => array:2 [
        //             "kode" => "BDM"
        //             "nama" => "GIGI BEDAH MULUT"
        //           ]
        //           "AsalRujukan" => array:2 [
        //             "kode" => "0173R043"
        //             "nama" => "RSIGM SULTAN AGUNG"
        //           ]
        //           "tujuanRujukan" => array:2 [
        //             "kode" => "1101R002"
        //             "nama" => "RSUD TUGUREJO"
        //           ]
        //           "peserta" => array:8 [
        //             "noKartu" => "0002084317389"
        //             "nama" => "MART SAPTONO"
        //             "tglLahir" => "1969-03-31"
        //             "noMr" => "NomorRm"
        //             "kelamin" => "Laki-Laki"
        //             "jnsPeserta" => "MANDIRI"
        //             "hakKelas" => null
        //             "asuransi" => "-"
        //           ]
        //         ]
        //       ]
        //     ]
        //   ]
        dd($dataApi);
        if ($responsePost['code']==200) {
            $response = array(
                'status'        => true,
                'message'       => $responsePost['data'],
                'data'          => ''
            );
        } else {
            $response = array(
                'status'        => false,
                'message'       => $responsePost['message'],
                'data'          => ''
            );
        };

        return response()->json($response);
    }

    public function update(Request $request)
    {
        $requestBody = array(
            "request" => array(
                "t_rujukan" => array (
                    "noRujukan" => $request->no_rujukan,
                    "tglRujukan" => date('Y-m-d'),
                    "tglRencanaKunjungan" => date('Y-m-d', strtotime($request->tanggal_rujukan)),
                    "ppkDirujuk" => $request->faskes_rujukan,
                    "jnsPelayanan" => $request->pelayanan_rujukan,
                    "catatan" => $request->catatan_rujukan,
                    "diagRujukan" => $request->diagnosa_rujukan,
                    "tipeRujukan" => $request->tipe_rujukan,
                    "poliRujukan" => $request->poli_rujukan,
                    "user" => env('BPJS_CONS_ID')
                )
            )
        );

        $responsePost = $this->requestPostBpjs('Rujukan/2.0/insert', $requestBody);
        $dataApi = Array(
            "requestBody"   => $requestBody,
            "response"      => $responsePost
        );
        // array:2 [
        //     "requestBody" => array:1 [
        //       "request" => array:1 [
        //         "t_rujukan" => array:10 [
        //           "noSep" => "0173R0430422V000004"
        //           "tglRujukan" => "2022-04-01"
        //           "tglRencanaKunjungan" => "2022-04-06"
        //           "ppkDirujuk" => "1101R002"
        //           "jnsPelayanan" => "2"
        //           "catatan" => "Test Buat rujukan keluar"
        //           "diagRujukan" => "I11.9"
        //           "tipeRujukan" => "0"
        //           "poliRujukan" => "BDM"
        //           "user" => "3833"
        //         ]
        //       ]
        //     ]
        //     "response" => array:4 [
        //       "flag" => "BPJS Kesehatan Webservice"
        //       "code" => "200"
        //       "message" => "OK"
        //       "data" => array:1 [
        //         "rujukan" => array:9 [
        //           "noRujukan" => "0173R0430422B000001"
        //           "tglRujukan" => "2022-04-01"
        //           "tglRencanaKunjungan" => "2022-04-06"
        //           "tglBerlakuKunjungan" => "2022-06-30"
        //           "diagnosa" => array:2 [
        //             "kode" => "I11.9"
        //             "nama" => "I11.9 - Hypertensive heart disease without (congestive) heart failure"
        //           ]
        //           "poliTujuan" => array:2 [
        //             "kode" => "BDM"
        //             "nama" => "GIGI BEDAH MULUT"
        //           ]
        //           "AsalRujukan" => array:2 [
        //             "kode" => "0173R043"
        //             "nama" => "RSIGM SULTAN AGUNG"
        //           ]
        //           "tujuanRujukan" => array:2 [
        //             "kode" => "1101R002"
        //             "nama" => "RSUD TUGUREJO"
        //           ]
        //           "peserta" => array:8 [
        //             "noKartu" => "0002084317389"
        //             "nama" => "MART SAPTONO"
        //             "tglLahir" => "1969-03-31"
        //             "noMr" => "NomorRm"
        //             "kelamin" => "Laki-Laki"
        //             "jnsPeserta" => "MANDIRI"
        //             "hakKelas" => null
        //             "asuransi" => "-"
        //           ]
        //         ]
        //       ]
        //     ]
        //   ]
        dd($dataApi);
        if ($responsePost['code']==200) {
            $response = array(
                'status'        => true,
                'message'       => $responsePost['data'],
                'data'          => ''
            );
        } else {
            $response = array(
                'status'        => false,
                'message'       => $responsePost['message'],
                'data'          => ''
            );
        };

        return response()->json($response);
    }
}
