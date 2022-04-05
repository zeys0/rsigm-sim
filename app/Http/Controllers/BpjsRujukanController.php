<?php

namespace App\Http\Controllers;

use App\Http\Traits\BpjsTraits;
use Illuminate\Http\Request;

use App\Services\BpjsRujukanService;
use Spipu\Html2Pdf\Html2Pdf;

class BpjsRujukanController extends Controller
{
    use BpjsTraits;
    protected $bpjsRujukanService;

    public function __construct(
        BpjsRujukanService $bpjsRujukanService
    ) {
        $this->bpjsRujukanService = $bpjsRujukanService;
    }

    public function index($idPendaftaran, $idSep)
    {
        return view('pages.bpjs.form_rujukan');
    }

    public function create(Request $request)
    {
        try {
            $created = $this->bpjsRujukanService->create($request);
            if ($created) {
                $response = array(
                    'status'        => true,
                    'message'       => "Create data sukses.",
                    'data'          => $created
                );
            } else {
                $response = array(
                    'status'        => false,
                    'message'       => "Create data gagal.",
                    'data'          => ''
                );
            };
        } catch (\Exception $exception) {
            $response = array(
                'status'    => false,
                'message'   => $exception->getMessage(),
                'data'      => ''
            );
        }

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

    public function delete(Request $request)
    {
        $delete = $this->bpjsRujukanService->delete($request);
        if ($delete['code']==200) {
            $response = array(
                'status'        => true,
                'message'       => $delete['data'],
                'data'          => ''
            );
        } else {
            $response = array(
                'status'        => false,
                'message'       => $delete['message'],
                'data'          => ''
            );
        };

        return response()->json($response);
    }

    public function dataApi(Request $request)
    {
        $getData = $this->bpjsRujukanService->getList($request);
        if ($getData['code']==200) {
            $response = array(
                'status'        => true,
                'message'       => $getData['data'],
                'data'          => ''
            );
            $data['data'] = $getData['data']['list'];
            return view('bpjs.rows_data_rujukan', $data);
        } else {
            return '<tr><td colspan="6" class="text-center">Data Tidak Ditemukan.</td></tr>';
        };
    }

    public function print($param)
    {
        $getData = $this->requestGetBpjs('/Rujukan/Keluar/' . $param);
        // dd($getData);
        if ($getData['code'] == '200') {
            $data       = $getData['data']['rujukan'];
            $filename   = "rujukan_" . $data['noRujukan'] . ".pdf";
            $content    = view('pages.printTemplate.print_bpjs_rujukan_faskes_lain', $data)->render();
            $html2pdf   = new Html2Pdf('P', 'A4', 'en');
            ob_end_clean();
            $html2pdf->writeHTML($content);
            $html2pdf->output($filename);
        } else {
            return '<center><h3 style="padding-top: 100px;">' . $getData['message'] . '</h3></center>';
        }
    }
}
