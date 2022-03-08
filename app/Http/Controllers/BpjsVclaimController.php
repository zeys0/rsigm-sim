<?php

namespace App\Http\Controllers;

use App\Http\Traits\BpjsTraits;
use Illuminate\Http\Request;
use Datatables;

use App\Pasien;
use App\SepBpjs;

class BpjsVclaimController extends Controller
{
    use BpjsTraits;

    public function getCariSep($param)
    {
        $getSep = $this->requestGetBpjs('Rujukan/' . $param);
        $checkPasien = null;
        if ($getSep['code']=="200") {
            $checkPasien = $this->checkPasienByNik($getSep['data']['rujukan']['peserta']['nik']);
            $response   = array(
                'status'    => true,
                'message'   => $getSep['message'],
                'data'      => array(
                    'sep' => $getSep['data'],
                    'pasien' => $checkPasien
                )
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => $getSep['message'],
                'data'      => array()
            );
        }
        return response()->json($response);
    }

    public function getCariPeserta($param)
    {
        $getSep = $this->requestGetBpjs('Peserta/nik/' . $param . '/tglSEP/' . date('Y-m-d'));
        if ($getSep["code"]==201) {
            $getSep = $this->requestGetBpjs('Peserta/nokartu/' . $param . '/tglSEP/' . date('Y-m-d'));
        }
        return $getSep;
    }

    public function getListRujukan($param)
    {
        $getData = $this->requestGetBpjs('Rujukan/List/Peserta/' . $param);
        if ($getData["code"]==200) {
            $result =   '<table class="table table-striped table-bordered">
                            <tr>
                                <th>No. Kunjungan</th>
                                <th>Tgl. Kunjungan</th>
                                <th>Faskes</th>
                                <th>Diagnosa</th>
                                <th>Poli Rujukan</th>
                            </tr>';
            for ($i=0; $i < count($getData['data']['rujukan']); $i++) {
                $result .=  '<tr>
                                <td>' . $getData['data']['rujukan'][$i]['noKunjungan'] .  '</td>
                                <td>' . $getData['data']['rujukan'][$i]['tglKunjungan'] .  '</td>
                                <td>' . $getData['data']['rujukan'][$i]['provPerujuk']['nama'] .  '</td>
                                <td>' . $getData['data']['rujukan'][$i]['diagnosa']['nama'] .  '</td>
                                <td>' . $getData['data']['rujukan'][$i]['poliRujukan']['nama'] .  '</td>
                            </tr>';
            }
            $result .= '</table>';

            return $result;
        } else {

        }
        return $getData;
    }

    public function getDiagnosa(Request $request)
    {
        $getData = $this->requestGetBpjs('referensi/diagnosa/' . $request->q);
        if ($getData['data']==null) {
            return response()->json(
                array(
                    'total_count' => 0,
                    'incomplete_results' => true,
                    'items' => []
                )
            );
        } else {
            $data = array_map(
                function ($data) {
                    return [
                        'id' => $data['kode'],
                        'text' => $data['nama'],
                    ];
                },
                $getData['data']['diagnosa']
            );

            return response()->json(
                array(
                    'total_count' => count($getData['data']['diagnosa']),
                    'incomplete_results' => true,
                    'items' => $data
                )
            );
        }
    }

    public function getFaskes(Request $request)
    {
        $getData = $this->requestGetBpjs('referensi/faskes/' . $request->q . '/2');
        if ($getData['data']==null) {
            return response()->json(
                array(
                    'total_count' => 0,
                    'incomplete_results' => true,
                    'items' => []
                )
            );
        } else {
            $data = array_map(
                function ($data) {
                    return [
                        'id' => $data['kode'],
                        'text' => $data['nama'],
                    ];
                },
                $getData['data']['faskes']
            );

            return response()->json(
                array(
                    'total_count' => count($getData['data']['faskes']),
                    'incomplete_results' => true,
                    'items' => $data
                )
            );
        }
    }

    public function getPoli(Request $request)
    {
        $getData = $this->requestGetBpjs('referensi/poli/' . $request->q);
        if ($getData['data']==null) {
            return response()->json(
                array(
                    'total_count' => 0,
                    'incomplete_results' => true,
                    'items' => []
                )
            );
        } else {
            $data = array_map(
                function ($data) {
                    return [
                        'id' => $data['kode'],
                        'text' => $data['nama'],
                    ];
                },
                $getData['data']['poli']
            );

            return response()->json(
                array(
                    'total_count' => count($getData['data']['poli']),
                    'incomplete_results' => true,
                    'items' => $data
                )
            );
        }
    }

    public function getPropinsi()
    {
        $getSep = $this->requestGetBpjs('referensi/propinsi');
        dd($getSep);
    }

    public function getKabupaten($param)
    {
        $getSep = $this->requestGetBpjs('referensi/kabupaten/propinsi/' . $param);
        dd($getSep);
    }

    public function getKecamatan($param)
    {
        $getSep = $this->requestGetBpjs('referensi/kecamatan/kabupaten/' . $param);
        dd($getSep);
    }

    public function getDokter($param)
    {
        $getSep = $this->requestGetBpjs('referensi/dokter/RATNAWATI');
        dd($getSep);
    }

    public function getDPJP($kodeLayanan)
    {
        $getDPJP = $this->requestGetBpjs('/referensi/dokter/pelayanan/2/tglPelayanan/' . date('Y-m-d') . '/Spesialis/' . $kodeLayanan);
        return response()->json($getDPJP);
    }

    public function getSep($param)
    {
        $getData = $this->requestGetBpjs('/monitoring/HistoriPelayanan/NoKartu/' . $param . '/tglMulai/2021-01-02/tglAkhir/' . date('Y-m-d'));
        if ($getData["code"]==200) {
            $result =   '<table class="table table-striped table-bordered">
                            <tr>
                                <th>No. SEP</th>
                                <th>Tgl. SEP</th>
                                <th>Faskes</th>
                                <th>Diagnosa</th>
                                <th class="text-center">
                                    <i class="icon-grid"></i>
                                </th>
                            </tr>';
            for ($i=0; $i < count($getData['data']['histori']); $i++) {
                $btnDelete = "deleteDataSep('" . $getData['data']['histori'][$i]['noSep'] . "')";
                $result .=  '<tr>
                                <td>' . $getData['data']['histori'][$i]['noSep'] .  '</td>
                                <td>' . $getData['data']['histori'][$i]['tglSep'] .  '</td>
                                <td>' . $getData['data']['histori'][$i]['ppkPelayanan'] .  '</td>
                                <td>' . $getData['data']['histori'][$i]['diagnosa'] .  '</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-xs btn-danger">
                                        <i class="icon-trash" onclick="' . $btnDelete . '"></i>
                                    </button>
                                </td>
                            </tr>';
            }
            $result .= '</table>';

            return $result;
        } else {

        }
        return $getData;
    }

    public function deleteSep($param)
    {
        $requestBody = array(
            "request" => array(
                "t_sep" => array(
                    "noSep" => $param,
                    "user" => env('BPJS_CONS_ID')
                )
            )
        );

        $getSep = $this->requestDeleteBpjs('/SEP/2.0/delete', $requestBody);
        dd($getSep);
    }

    public function getSignature()
    {
        $getData = $this->checkIgnature();
        dd($getData);
    }

    public function postCreateSep()
    {
        $requestBody = array(
            "request" => array(
                "t_sep" => array(
                    "noKartu" => "0002084317389",
                    "tglSep" => "2022-02-18",
                    "ppkPelayanan" => "0173R043",
                    "jnsPelayanan" => "2",
                    "klsRawat" => array(
                        "klsRawatHak" => "",
                        "klsRawatNaik" => "",
                        "pembiayaan" => "",
                        "penanggungJawab" => ""
                    ),
                    "noMR" => "MR00001",
                    "rujukan" => array(
                        "asalRujukan" => "1",
                        "tglRujukan" => "2022-01-31",
                        "noRujukan" => "0173B0300122P000026",
                        "ppkRujukan" => "0173B030"
                    ),
                    "catatan" => "testinsert RI",
                    "diagAwal" => "I11",
                    "poli" => array(
                        "tujuan" => "BDM",
                        "eksekutif" => "0"
                    ),
                    "cob" => array(
                        "cob" => "0"
                    ),
                    "katarak" => array(
                        "katarak" => "0"
                    ),
                    "jaminan" => array(
                        "lakaLantas" => "0",
                        "noLP" => "",
                        "penjamin" => array(
                            "tglKejadian" => "",
                            "keterangan" => "",
                            "suplesi" => array(
                                "suplesi" => "0",
                                "noSepSuplesi" => "",
                                "lokasiLaka" => array(
                                    "kdPropinsi" => "",
                                    "kdKabupaten" => "",
                                    "kdKecamatan" => ""
                                )
                            )
                        )
                    ),
                    "tujuanKunj" => "0",
                    "flagProcedure" => "",
                    "kdPenunjang" => "",
                    "assesmentPel" => "",
                    "skdp" => array(
                        "noSurat" => "",
                        "kodeDPJP" => "19112"
                    ),
                    "dpjpLayan" => "19112",
                    "noTelp" => "081111111101",
                    "user" => env('BPJS_CONS_ID')
                )
            )
        );

        $getSep = $this->requestPostBpjs('SEP/2.0/insert', $requestBody);
        dd($getSep);
    }

    public function postPengajuanSep()
    {
        $requestBody = array(
            "request" => array(
                "t_sep" => array(
                    "noKartu" => "0002084317389",
                    "tglSep" => "2022-01-31",
                    "jnsPelayanan" => "2",
                    "jnsPengajuan" => "1",
                    "keterangan" => "Test Pengajuan",
                    "user" => env('BPJS_CONS_ID')
                )
            )
        );

        $getSep = $this->requestPostBpjs('Sep/pengajuanSEP', $requestBody);
        dd($getSep);
    }

    public function checkPasienByNik($nik)
    {
        $dataPasien = Pasien::where('ktp', $nik)->first();
        return $dataPasien;
    }

    public function kunjungan(Request $request)
    {
        $data = SepBpjs::where('tglSep', '>=', date('Y-m-d', strtotime($request->tanggal_awal)))
            ->where('tglSep', '<=', date('Y-m-d', strtotime($request->tanggal_akhir)))
            ->with('pendaftaran')
            ->with('pendaftaran.pasien');
        return Datatables::of($data)
            ->addColumn(
                'action',
                function ($data) {
                    return  '<a href="/kunjunganBpjs/dataDetail/' . $data->id . '" class="btn btn-xs btn-round btn-success">
                            <i class="la flaticon-search-2"></i>
                        </a>';
                }
            )
            ->rawColumns(['action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function dataDetail(int $idSep = 0)
    {
        $data['sep'] = SepBpjs::where('id', $idSep)->first();
        return view('pages.kunjungan.form_kunjungan_pasien_bpjs', $data);
    }

    public function postRencanaControl()
    {
        $requestBody = array(
            "request" => array(
                "noSEP" => "0173R0430322V000002",
                "tglRencanaKontrol" => "2022-03-07",
                "kodeDokter" => "19112",
                "poliKontrol" => "BDM",
                "user" => env('BPJS_CONS_ID')
            )
        );

        // array:4 [
        //     "flag" => "BPJS Kesehatan Webservice"
        //     "code" => "200"
        //     "message" => "Ok"
        //     "data" => array:8 [
        //       "noSuratKontrol" => "0173R0430322K000001"
        //       "tglRencanaKontrol" => "2022-03-08"
        //       "namaDokter" => "drg. Yayun Siti Rochmah, Sp. BM"
        //       "noKartu" => "0002084317389"
        //       "nama" => "MART SAPTONO"
        //       "kelamin" => "Laki-laki"
        //       "tglLahir" => "1969-03-31"
        //       "namaDiagnosa" => null
        //     ]
        //   ]

        // array:4 [
        //     "flag" => "BPJS Kesehatan Webservice"
        //     "code" => "203"
        //     "message" => "Gagal simpan! Sudah Diterbitkan Rencana Kunjungan Kontrol Di Tanggal Yang Sama."
        //     "data" => null
        //   ]

        // array:4 [
        //     "flag" => "BPJS Kesehatan Webservice"
        //     "code" => "204"
        //     "message" => "Tanggal rencana kontrol tidak boleh lebih kecil dari tanggal SEP"
        //     "data" => null
        //   ]

        $getSep = $this->requestPostBpjs('/RencanaKontrol/insert', $requestBody);
        dd($getSep);
    }
}
