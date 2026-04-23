<?php

namespace App\Http\Controllers;

use App\Http\Traits\BpjsTraits;
use Illuminate\Http\Request;
use Datatables;

use App\Services\BpjsVclaimService;

use App\Pasien;
use App\BpjsSep;
use App\LogPendaftaran;

use Carbon\Carbon;
use Spipu\Html2Pdf\Html2Pdf;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PdfController;
use App\Karyawan;

class BpjsVclaimController extends Controller
{
    use BpjsTraits;
    protected $bpjsVclaimService;

    public function __construct(
        BpjsVclaimService $bpjsVclaimService
    ) {
        $this->bpjsVclaimService = $bpjsVclaimService;
    }

    public function getCariSep($param)
    {
        $getRujukan = $this->requestGetBpjs('Rujukan/' . $param);
        $checkPasien = null;
        if ($getRujukan['code']=="200") {
            $checkPasien = $this->checkPasienByNik($getRujukan['data']['rujukan']['peserta']['nik'], 'pasien');
            $response   = array(
                'status'    => true,
                'message'   => $getRujukan['message'],
                'type'      => 'Rujukan',
                'data'      => array(
                    'data'      => $getRujukan['data'],
                    'pasien'    => $checkPasien
                )
            );
        } else {
            $getRujukan = $this->requestGetBpjs('Rujukan/RS/' . $param);
            if ($getRujukan['code']=="200") {
                $checkPasien = $this->checkPasienByNik($getRujukan['data']['rujukan']['peserta']['nik'], 'pasien');
                $response   = array(
                    'status'    => true,
                    'message'   => $getRujukan['message'],
                    'type'      => 'Rujukan',
                    'data'      => array(
                        'data'      => $getRujukan['data'],
                        'pasien'    => $checkPasien
                    )
                );
            } else {
                $getPeserta = $this->requestGetBpjs('Peserta/nokartu/' . $param . '/tglSEP/' . date('Y-m-d'));
                if ($getPeserta['code']=="200") {
                    $checkPasien = $this->checkPasienByNik($getPeserta['data']['peserta']['nik']);
                    $response   = array(
                        'status'    => true,
                        'message'   => $getPeserta['message'],
                        'type'      => 'Peserta',
                        'data'      => array(
                            'data'      => $getPeserta['data'],
                            'pasien'    => $checkPasien
                        )
                    );
                } else {
                    $getNik = $this->requestGetBpjs('Peserta/nik/' . $param . '/tglSEP/' . date('Y-m-d'));
                    if ($getNik['code']=="200") {
                        $checkPasien = $this->checkPasienByNik($getNik['data']['peserta']['nik'], 'pasien');
                        $response   = array(
                            'status'    => true,
                            'message'   => $getNik['message'],
                            'type'      => 'Nik',
                            'data'      => array(
                                'data'      => $getNik['data'],
                                'pasien'    => $checkPasien
                            )
                        );
                    } else {
                        $getSpri = $this->requestGetBpjs('RencanaKontrol/noSuratKontrol/' . $param);
                        if ($getSpri['code']=="200") {
                            // $checkPasien = $this->checkPasienByNik($getSpri['data']['peserta']['nik'], 'pasien');
                            $response   = array(
                                'status'    => true,
                                'message'   => $getSpri['message'],
                                'type'      => 'Spri',
                                'data'      => array(
                                    'data'      => $getSpri['data'],
                                    'pasien'    => $checkPasien
                                )
                            );
                        } else {
                            $response   = array(
                                'status'    => false,
                                'message'   => 'Data tidak ditemukan.',
                                'data'      => array()
                            );
                        }
                    }
                }
            }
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
            $getData = $this->requestGetBpjs('Rujukan/RS/List/Peserta/' . $param);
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
                return '<div class="alert alert-danger" role="alert">
                    Data Rujukan Tidak Ditemukan
                    </div>';
            }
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

    public function getDpjp(Request $request)
    {
        $getData = $this->requestGetBpjs('referensi/dokter/' . $request->q);
        dd($getData);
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
        $getSep = $this->requestGetBpjs('referensi/dokter/' . $param);
        dd($getSep);
    }

    public function getDpjpPoli(Request $request)
    {
        if ($request->poli_bpjs=="IGD") {
            $getDPJP = $this->requestGetBpjs('/referensi/dokter/pelayanan/1/tglPelayanan/' . $request->tglSep . '/Spesialis/' . $request->poli_bpjs);
        } else {
            $getDPJP = $this->requestGetBpjs('/referensi/dokter/pelayanan/2/tglPelayanan/' . $request->tglSep . '/Spesialis/' . $request->poli_bpjs);
        }
        return response()->json($getDPJP);
    }

    public function getSep($param)
    {
        $getData = $this->requestGetBpjs('/monitoring/HistoriPelayanan/NoKartu/' . $param . '/tglMulai/'. Carbon::now()->subDays(89)->format('Y-m-d') .'/tglAkhir/' . date('Y-m-d'));
        if ($getData["code"]==200) {
            $result =   '<table class="table table-striped table-bordered">
                            <tr>
                                <th>No. SEP</th>
                                <th>Tgl. SEP</th>
                                <th>Faskes</th>
                                <th>Diagnosa</th>
                            </tr>';
            for ($i=0; $i < count($getData['data']['histori']); $i++) {
                $result .=  '<tr>
                                <td>' . $getData['data']['histori'][$i]['noSep'] .  '</td>
                                <td>' . $getData['data']['histori'][$i]['tglSep'] .  '</td>
                                <td>' . $getData['data']['histori'][$i]['ppkPelayanan'] .  '</td>
                                <td>' . $getData['data']['histori'][$i]['diagnosa'] .  '</td>
                            </tr>';
            }
            $result .= '</table>';

            return $result;
        } else {
            return '<div class="alert alert-danger" role="alert">
                Data Histori Pelayanan Tidak Ditemukan
                </div>';
        }
        return $getData;
    }

    public function checkSep($param)
    {
        $cekSEP = $this->requestGetBpjs('SEP/' . $param);
        if ($cekSEP['code'] != '200') {
            $response = array(
                'status' => false,
                'message' => $cekSEP['message'],
                'note' => '',
            );
        } else {
            $response = array(
                'status' => true,
                'message' => $cekSEP['message'],
                'note' => '',
                'data' => $cekSEP['data']
            );
        }
        return response()->json($response);
    }

    public function updateSep(Request $request)
    {
        $updated = $this->bpjsVclaimService->updateBpjsVclaim($request);
        if ($updated['code'] == '201') {
            $response = array(
                'status' => false,
                'message' => 'Data gagal diedit',
                'note' => $updated['message'],
                'data' => $updated
            );
        } else {
            $response = array(
                'status' => true,
                'message' => 'data berhasil diedit',
                'note' => '',
                'data' => $updated
            );
        }
        return response()->json($response);
    }

    public function deleteSep(Request $request)
    {
        $deleted = $this->bpjsVclaimService->deleteBpjsVclaim($request);
        if ($deleted['code'] == '200') {
            $response = array(
                'status' => true,
                'message' => 'Data SEP berhasil dihapus.',
                'note' => 'Halaman akan kami lanjutkan ke Halaman kunjungan pasien Bpjs',
                'data' => $deleted
            );

        } else {
            $response = array(
                'status' => false,
                'message' => 'Data SEP gagal dihapus.',
                'note' => $deleted['message'],
                'data' => $deleted
            );
        }
        return response()->json($response);
    }

    public function printSep($param, PdfController $pdfController)
    {
        $rujukan = null;
        $sep = $this->requestGetBpjs('SEP/' . $param);
        if ($sep['code'] == '200') {
            $data = $sep['data'];
            // dd($data);
            $data['rujukan'] = $rujukan;
            if ($data['kontrol']['noSurat'] != null) {
                $rujukan = $this->requestGetBpjs('RencanaKontrol/noSep/' . $param)['data'];
                $data['diagnosa'] = $rujukan['diagnosa'];
                $data['rujukan']['provPerujuk'] = $rujukan['provPerujuk']['nmProviderPerujuk'];
                $data['rujukan']['poli'] = $rujukan['poli'];
            } elseif ($data['noRujukan'] != "") {
                $rujukan = $this->requestGetBpjs('Rujukan/' . $data['noRujukan'])['data']['rujukan'];
                // dd($rujukan);
                $data['diagnosa'] = $rujukan['diagnosa']['kode'] . ' - ' . $rujukan['diagnosa']['nama'];
                $data['rujukan']['provPerujuk'] = $rujukan['provPerujuk']['nama'];
                $data['rujukan']['poli'] = $rujukan['poliRujukan']['nama'];

                if(isset($dataSpesialis) && isset($dataRekamMedis)) {
                    $info = json_decode($dataSpesialis->information);
                    $fisik = json_decode($dataRekamMedis->information);

                    $data['anamnesa'] = isset($info->subjective) ? wordwrap($info->subjective, 30, true) : '';
                    $data['fisik'] = isset($fisik->td, $fisik->nadi, $fisik->suhu, $fisik->bb, $fisik->tb, $fisik->kesadaran) ? $fisik->td . 'mmHg' . ' <br> ' . $fisik->nadi . 'x/menit' . ' <br> ' . $fisik->suhu . '°C' . ' <br> ' . $fisik->bb . 'kg' . ' <br> ' . $fisik->tb . 'cm' . ' <br> ' . $fisik->kesadaran . 'GCS' : '';
                    if(isset($info->icd10id)){
                        for($i=0; $i < count($info->icd10id); $i++){
                            $icd10_code = $info->icd10kode[$i];
                            $icd10_nama = $info->icd10nama[$i];
                        }
                    }

                    $data['primer_code'] = isset($icd10_code) ?  $icd10_code . "<br>\n" : '';
                    $data['primer_name'] = isset($icd10_code) ? $icd10_nama . "<br>\n" : '';
                    $data['sekunder'] = '-';

                    if(isset($info->icd9id)){
                        for($i=0; $i < count($info->icd9id); $i++){
                            $icd9_code = $info->icd9kode[$i];
                            $icd9_nama = $info->icd9nama[$i];
                        }
                    }
                    $data['terapi_code'] = isset($icd9_code) ? $icd9_code . "<br>\n" : '';
                    $data['terapi_name'] = isset($icd9_code) ? $icd9_nama . "<br>\n" : '';
                }
            }

            $dataPendaftaran = LogPendaftaran::where('noSep', $param)->first();
            if ($dataPendaftaran != null) {
                $data['pendaftaran'] = $dataPendaftaran;
                $data['pendaftaranDetail'] = json_decode($data['pendaftaran']->information);
                $data['pendaftaran']->printedBy = Auth::user()->name;
                $data['pendaftaran']->printDate = date('d/m/Y H:i:s', strtotime(now()));

                $dataRekamMedis = $dataPendaftaran->riwayat_pasien
                    ->where('unit_id', $dataPendaftaran->unit_id)
                    ->where('log_type', '!=', 'Pendaftaran')
                    ->first();

                if ($dataRekamMedis != null) {
                    switch ($dataRekamMedis->log_type) {
                        case 'Spesialis':
                            $logSpesialis = $data['pendaftaran']->log_spesialis->first();
                            if ($logSpesialis != null) {
                                $data['pendaftaran']->informationDsc = json_decode($logSpesialis->information);
                            }
                            break;

                        case 'Rawat Inap':
                            $logRawatInap = $data['pendaftaran']->logRekamMedis->where('tipe', 'Rawat Inap')->first();
                            if ($logRawatInap != null) {
                                $dataCpptDefault = $logRawatInap->logRekamMedisCppt->where('is_default', 1)->first();
                                if ($dataCpptDefault != null) {
                                    $data['pendaftaran']->informationDsc = json_decode($dataCpptDefault->information);
                                    $data['pendaftaran']->icd10CpptDefault = $dataCpptDefault->logIcd10;
                                    $data['pendaftaran']->icd9CpptDefault = $dataCpptDefault->logIcd9;
                                }
                            }
                            break;

                        default:
                            $logSpesialis = $data['pendaftaran']->log_spesialis->first();
                            if ($logSpesialis != null) {
                                $data['pendaftaran']->informationDsc = json_decode($logSpesialis->information);
                            }
                            break;
                    }
                }

                $data['pendaftaran']->pemeriksaanFisik = $pdfController->getPemeriksaanFisik($data['pendaftaran']);
            }

            // cari data dokter berdasarkan dpjp -> kdDPJP
            $dataDokter = Karyawan::where('kode_dokter_bpjs', $data['dpjp']['kdDPJP'])->first();
            // dd($dataDokter);
            if ($dataDokter != null) {
                $data['nama_dokter'] = $dataDokter->name;
            } else {
                $data['nama_dokter'] = $data['dpjp']['nmDPJP'];
            }

            $filename   = "sep_" . $data['noSep'] . ".pdf";
            $content    = view('pages.printTemplate.print_bpjs_sep', $data)->render();
            $html2pdf   = new Html2Pdf('P', 'F4', 'en');
            if (ob_get_contents()) ob_end_clean();
            $html2pdf->writeHTML($content);
            $html2pdf->output($filename);
        } else {
            return '<center><h3 style="padding-top: 100px;">' . $sep['message'] . '</h3></center>';
        }
    }

    public function deleteSepManual($param)
    {
        $requestBody = array(
            "request" => array(
                "t_sep" => array(
                    "noSep" => $param,
                    "user" => config('bpjs.cons_id')
                )
            )
        );

        $deleteSep = $this->requestDeleteBpjs('/SEP/2.0/delete', $requestBody);
        dd($deleteSep);
    }

    public function getSignature()
    {
        $getData = $this->checkIgnature();
        dd($getData);
    }

    public function postPengajuanSep(Request $request)
    {
        $requestBody = array(
            "request" => array(
                "t_sep" => array(
                    "noKartu" => $request->noKartu,
                    "tglSep" => date('Y-m-d', strtotime($request->tglSep)),
                    "jnsPelayanan" => $request->jnsPelayanan,
                    "jnsPengajuan" => "1",
                    "keterangan" => $request->keterangan,
                    "user" => config('bpjs.cons_id')
                )
            )
        );

        $responsePost = $this->requestPostBpjs('Sep/pengajuanSEP', $requestBody);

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

    public function checkPasienByNik($nik, $jenisPasien = null)
    {
        $dataPasien = Pasien::where('ktp', $nik)
            ->when($jenisPasien != null, function($query) use ($jenisPasien) {
                $query->where('pasien_type', $jenisPasien);
            })
            ->with(['ras', 'pasien_jenis', 'pasien_pendidikan', 'pasien_pekerjaan'])
            ->first();
        return $dataPasien;
    }

    public function kunjungan(Request $request)
    {
        $data = BpjsSep::where('tglSep', '>=', date('Y-m-d', strtotime($request->tanggal_awal)))
            ->where('tglSep', '<=', date('Y-m-d', strtotime($request->tanggal_akhir)))
            ->where('status', 'Aktif')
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
        $data['sep'] = BpjsSep::where('id', $idSep)->first();
        return view('pages.kunjungan.form_kunjungan_pasien_bpjs', $data);
    }

    public function dataApi(Request $request)
    {
        $getData = $this->bpjsVclaimService->getListSepKunjungan($request);
        if ($getData['code']==200) {
            $data['data'] = $getData['data']['sep'];
            return view('bpjs.rows_data_sep', $data);
        } else {
            return '<tr><td colspan="6" class="text-center">Data Tidak Ditemukan.</td></tr>';
        };
    }

    public function getTest()
    {
        $getTest = $this->requestGetBpjs('Rujukan/Keluar/0173R0430422B000012');
        dd($getTest);
    }
}
