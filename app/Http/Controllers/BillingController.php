<?php

namespace App\Http\Controllers;

use App\Services\DatatableService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

use App\LogTindakan;
use App\LogBilling;
use App\LogRawatInap;
use App\LogSpesialis;
use App\LogIgd;
use App\LogFarmasi;
use App\LogOralScreening;
use App\Pasien;
use App\Karyawan;
use App\RiwayatPasien;
use App\User;

use App\Services\BillingService;

use App\Repositories\RiwayatPasienRepository;
use App\Repositories\LogFarmasiRepository;
use App\Repositories\BillingRepository;
use App\Helpers\CustomHelpers;

use Spipu\Html2Pdf\Html2Pdf;
use Illuminate\Support\Facades\Auth;
use Riskihajar\Terbilang\Terbilang;
use Yajra\DataTables\DataTables;



class BillingController extends Controller
{

    /**
     * Fungsi untuk menyimpan data billing dan mengupdate total cost
     * 
     * @param Request $request menerima data dari view
     * 
     * @return mixed
     */
    public function saveBillingData(Request $request)
    {

        if ($request->logtindakanid) {
            try {
                DB::beginTransaction();
                for ($i = 0; $i < count($request->logtindakanid); $i++) {
                    $totalCost = CustomHelpers::parseNumber($request->fixedCost[$i]) + CustomHelpers::parseNumber($request->variabelCost[$i]);
                    $hargaJual = $totalCost + CustomHelpers::parseNumber($request->laba[$i]);
                    $tarif = $hargaJual + CustomHelpers::parseNumber($request->jasaMedis[$i]);
                    $logTindakan = LogTindakan::find($request->logtindakanid[$i]);
                    $logTindakan->update(
                        [
                            'fixed_cost' => CustomHelpers::parseNumber($request->fixedCost[$i]),
                            'variabel_cost' => CustomHelpers::parseNumber($request->variabelCost[$i]),
                            'total_cost' => CustomHelpers::parseNumber($totalCost),
                            'laba' => CustomHelpers::parseNumber($request->laba[$i]),
                            'harga_jual' => CustomHelpers::parseNumber($hargaJual),
                            'jasa_medis' => CustomHelpers::parseNumber($request->jasaMedis[$i]),
                            'tarif' => CustomHelpers::parseNumber($tarif),
                            'tarif_pembulatan' => ceil($tarif),
                            'user_id' => Auth::user()->id
                        ]
                    );
                    LogBilling::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
                        [
                            'pembayaran_total' => CustomHelpers::parseNumber($request->billingGrandtotal),
                            'pembayaran_diskon' => CustomHelpers::parseNumber($request->billingSetelahDiskon),
                            'pembayaran_bersih' => CustomHelpers::parseNumber($request->billingBayar)
                        ]
                    );
                    RiwayatPasienRepository::insertTotalCost($request->logPendaftaranId, $request->logidpasien[$i], CustomHelpers::parseNumber($request->subTotalPerLog[$i]));
                }

                $logType = RiwayatPasien::select('log_type')->where('log_pendaftaran_id', '=', $request->logPendaftaranId)->get();
                foreach ($logType as $tipe_log) {
                    switch ($tipe_log->log_type) {
                        case "Rawat Inap":
                            LogRawatInap::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
                                [
                                    'status' => 'Done'
                                ]
                            );
                            break;
                        case "Spesialis":
                            LogSpesialis::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
                                [
                                    'status' => 'Done'
                                ]
                            );
                            break;
                        case "IGD":
                            LogIgd::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
                                [
                                    'status' => 'Done'
                                ]
                            );
                            break;
                        case "Oral Screening":
                            LogOralScreening::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
                                [
                                    'status' => 'Done'
                                ]
                            );
                            break;
                        default:
                    }
                }
                RiwayatPasien::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
                    [
                        'log_status' => 'Done'
                    ]
                );
                DB::commit();
                $response = [
                    'status' => true,
                    'message' => 'Berhasil mengedit data'
                ];
            } catch (\Exception $e) {
                DB::rollback();
                $response = [
                    'status' => false,
                    'message' => 'Gagal mengedit data'
                ];
                throw $e;
            }
        } else {
            try {
                DB::beginTransaction();
                LogBilling::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
                    [
                        'pembayaran_total' => CustomHelpers::parseNumber($request->billingGrandtotal),
                        'pembayaran_diskon' => CustomHelpers::parseNumber($request->billingSetelahDiskon),
                        'pembayaran_bersih' => CustomHelpers::parseNumber($request->billingBayar)
                    ]
                );
                $logType = RiwayatPasien::select('log_type')->where('log_pendaftaran_id', '=', $request->logPendaftaranId)->get();
                foreach ($logType as $tipe_log) {
                    switch ($tipe_log->log_type) {
                        case "Rawat Inap":
                            LogRawatInap::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
                                [
                                    'status' => 'Done'
                                ]
                            );
                            break;
                        case "Spesialis":
                            LogSpesialis::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
                                [
                                    'status' => 'Done'
                                ]
                            );
                            break;
                        case "IGD":
                            LogIgd::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
                                [
                                    'status' => 'Done'
                                ]
                            );
                            break;
                        case "Oral Screening":
                            LogOralScreening::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
                                [
                                    'status' => 'Done'
                                ]
                            );
                            break;
                        default:
                    }
                }
                RiwayatPasien::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
                    [
                        'log_status' => 'Done'
                    ]
                );
                DB::commit();
                $response = [
                    'status' => true,
                    'message' => 'Berhasil mengedit data'
                ];
            } catch (Exception $e) {
                DB::rollback();
                throw $e->getMessage();
            }
        }


        return response()->json($response);
    }

    /**
     * Fungsi untuk mencetak data billing
     * 
     * @param Request $request menerima data request
     * 
     * @return mixed
     */
    public function cetakBilling(Request $request)
    {
        $dataLogId = explode(",", $request->dataLogId);
        $logFarmasiId = LogFarmasi::where('log_pendaftaran_id', '=', $request->id)->where('deleted_at', '=', null)->first();
        $riwayatFarmasi = new LogFarmasiRepository();
        $data['data'] = LogTindakan::whereIn('log_id', $dataLogId)->where('deleted_at', '=', null)->get();
        $data['data']->riwayatBillingLogId = LogTindakan::select('log_id')->whereIn('log_id', $dataLogId)->where('deleted_at', '=', null)->pluck('log_id')->toArray();
        $data['data']->riwayatFarmasi = $riwayatFarmasi->getDataObat($logFarmasiId->id);
        $data['data']->logBilling = LogBilling::where('log_pendaftaran_id', '=', $request->id)->with('pasien')->with('logPendaftaran')->first();
        $data['data']->dataLogId = $dataLogId;
        $totalHargaTindakan = 0;
        $totalHargaFarmasi = 0;
        $dokterid = [];
        $dokterName = [];

        if ($data['data'] == null) {
            return redirect()->back();
        }

        foreach ($data['data'] as $dataTindakan) {
            $totalHargaTindakan += $dataTindakan->tarif_pembulatan;
            switch ($dataTindakan->log_type) {
                case 'IGD':
                    $dokterid[] = LogIgd::where('log_pendaftaran_id', '=', $request->id)->pluck('dokter_id');
                    break;
                case 'Spesialis':
                    $dokterid[] = LogSpesialis::where('log_pendaftaran_id', '=', $request->id)->pluck('dokter_id');
                    break;
                case 'Rawat Inap':
                    $dokterid[] = LogRawatInap::where('log_pendaftaran_id', '=', $request->id)->pluck('dokter_id');
                    break;
                default:
                    $dokterid[] = 'Belum ditentukan';
            }
        }

        foreach ($data['data']->riwayatFarmasi as $dataFarmasi) {
            $totalHargaFarmasi += $dataFarmasi->harga_jual;
        }
        
        foreach ($dokterid as $idDokter) {
            $dokterName[] = Karyawan::where('id', '=', $idDokter)->pluck('nama');
        }

        $hargaSetelahDiskon = $totalHargaTindakan - ($totalHargaTindakan - $data['data']->logBilling->pembayaran_diskon);

        $terbilang = new Terbilang;
        $data['data']->hargaTerbilang = $terbilang->make($hargaSetelahDiskon + $totalHargaFarmasi);
        $data['data']->namaKasir = Auth::user()->name;
        $data['data']->namaDokter =  str_replace(['[','"',']'], '', implode(',', $dokterName));
        $data['dataDetail'] = json_decode($data['data']);

        $content        = view('pages.billing.cetak_billing_pdf', $data)->render();
        $html2pdf       = new Html2Pdf('P', 'A4', 'en');
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }

    /**
     * Menampilkan data billing
     * 
     * @return mixed
     */
    public function index()
    {
        return view('pages.billing.data_billing');
        
    }

    /**
     * Get data billing
     * 
     * @param DatatableService  $datatableService  men-generate datatable
     * @param BillingRepository $billingRepository men-generate data
     * 
     * @return datatable
     */
    public function getDataBilling(DatatableService $datatableService, BillingRepository $billingRepository)
    {
        $listDataDone = [];
        $logPendaftaranId = $billingRepository->getLogPendaftaranIdFromBilling();
        for ($indexId = 0; $indexId < count($logPendaftaranId); $indexId++) {
            $billingId = $billingRepository->getReadyBillingId($logPendaftaranId[$indexId]->log_pendaftaran_id);
            if (!empty($billingId)) {
                $listDataDone[$indexId] = $billingId[0]->log_pendaftaran_id;
            }
        }
        $listDataBilling = $billingRepository->getListBilling($listDataDone)->get();

        return $datatableService->logTransaction(
            $listDataBilling,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    /**
     * Menampilkan data report
     * 
     * @return mixed
     */
    public function report()
    {
        return view('pages.billing.billing_report');
    }

    /**
     * Mendapatkan data report
     * 
     * @param Request           $request           menerima data request
     * @param DatatableService  $datatableService  men-generate datatable
     * @param BillingRepository $billingRepository repository billing
     * 
     * @return mixed
     */
    public function getListReportData(Request $request, DatatableService $datatableService, BillingRepository $billingRepository)
    {
        $listReportData = $billingRepository->getListDataReport($request->tanggal_awal, $request->tanggal_akhir, $request->filter_pasien)->get();
        return $datatableService->logTransaction(
            $listReportData,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    public function getDataFormKlinikIntegrasi(Request $request)
    {
        
        $rekamMedis        = $this->http_request("http://103.28.220.98:8084/?no_pasien=" . $request->no_pasien);
        $rekamMedisResult  = json_decode($rekamMedis, true);

        // check ketersediaan data pasien
            $checkPasien    = Pasien::where('nomor_rm', '=', $rekamMedisResult['data']['no_pasien'])->first();
            if ($checkPasien==null) {
                switch ($rekamMedisResult['data']['status_pernikahan']) {
                    case 1:
                        $status_nikah = 'Belum Menikah';
                        break;
                    case 2:
                        $status_nikah = 'Sudah Menikah';
                        break;
                    default:
                        $status_nikah = 'Belum Menikah';
                        break;
                }

                Pasien::create(
                    [
                        'nama'              => $rekamMedisResult['data']['nama'],
                        'nomor_rm'          => $rekamMedisResult['data']['no_pasien'],
                        'alamat'            => $rekamMedisResult['data']['alamat'],
                        'agama'             => $rekamMedisResult['data']['agama'],
                        'golongan_darah'    => ($rekamMedisResult['data']['goldarah']==null ? 'Tidak Tahu' : $rekamMedisResult['data']['goldarah']),
                        'tanggal_lahir'     => date('Y-m-d', strtotime($rekamMedisResult['data']['tanggal_lahir'])),
                        'kelamin'           => $rekamMedisResult['data']['jenis_kelamin'],
                        'status_pernikahan' => $status_nikah,
                        'pekerjaan'         => $rekamMedisResult['data']['pekerjaan'],
                        'telp'              => $rekamMedisResult['data']['telp'],
                        'ktp'               => (($rekamMedisResult['data']['identitas']=='ktp') ? $rekamMedisResult['data']['identitas_nomor'] : ''),
                        'sim'               => (($rekamMedisResult['data']['identitas']=='sim') ? $rekamMedisResult['data']['identitas_nomor'] : ''),
                        'passport'          => (($rekamMedisResult['data']['identitas']=='passport') ? $rekamMedisResult['data']['identitas_nomor'] : ''),
                        'alergi'            => '~',
                        // 'kelurahan_id'      => $request->kelurahan_id,
                        'pekerjaan_id'      => 1,
                        'pendidikan_id'     => 1
                    ]
                );
            }
        // check ketersediaan data pasien

        // check ketersediaan data mahasiswa
            foreach ($rekamMedisResult['data']['rekam_medis'] as $rekamMedis) {
                // dd($rekamMedis['petugas']);
                $checkMahasiswa = User::where('username', '=', $rekamMedis['petugas']['username'])
                    ->orWhere('email', '=', $rekamMedis['petugas']['email'])
                    ->first();
                if ($checkMahasiswa==null) {
                    user::create(
                        [
                            'username'          => $rekamMedis['petugas']['username'],
                            'name'              => $rekamMedis['petugas']['display_name'],
                            'email'             => $rekamMedis['petugas']['email'],
                            'password'          => bcrypt($rekamMedis['petugas']['username']),
                            'users_groups_id'   => 2
                        ]
                    );
                }
            }
        // check ketersediaan data mahasiswa
        
        $response       = array(
            'pasien_check'      => $checkPasien,
            'mahasiswa_check'   => !empty($checkMahasiswa) ? $checkMahasiswa : '',
            'api_result'        => $rekamMedisResult
        );

        return response()->json($response);
    }

    public function http_request($url){
        // persiapkan curl
        $ch = curl_init(); 
    
        // set url 
        curl_setopt($ch, CURLOPT_URL, $url);
        
        // set user agent    
        curl_setopt($ch,CURLOPT_USERAGENT,'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.8.1.13) Gecko/20080311 Firefox/2.0.0.13');
    
        // return the transfer as a string 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
    
        // $output contains the output string 
        $output = curl_exec($ch); 
    
        // tutup curl 
        curl_close($ch);      
    
        // mengembalikan hasil curl
        return $output;
    }

    public function getDataPasien(Request $request)
    {
        
        $dataPasien        = $this->http_request("http://103.28.220.98:8084/pasien?q=" . $request->q . "&page=" . $request->page);
        $dataPasienResult  = json_decode(str_replace('nama', 'text', (str_replace('no_pasien', 'id', $dataPasien))), true);

        return response()->json(
            array(
                'total_count' => 0,
                'incomplete_results' => true,
                'items' => $dataPasienResult['data'],
            )
        );

        return $dataPasienResult;
    }

    public function createBillingKlinikIntegrasi(Request $request)
    {
        $this->billingService->createLogBilling($pendaftaranId, 17, $pasienId);
    }

    public function createFormKlinikIntegrasi(Request $request)
    {
        // dd(json_decode($request->data));
        // if ($request->logtindakanid) {
        //     try {
        //         DB::beginTransaction();
        //         for ($i = 0; $i < count($request->logtindakanid); $i++) {
        //             $totalCost = CustomHelpers::parseNumber($request->fixedCost[$i]) + CustomHelpers::parseNumber($request->variabelCost[$i]);
        //             $hargaJual = $totalCost + CustomHelpers::parseNumber($request->laba[$i]);
        //             $tarif = $hargaJual + CustomHelpers::parseNumber($request->jasaMedis[$i]);
        //             $logTindakan = LogTindakan::find($request->logtindakanid[$i]);
        //             $logTindakan->update(
        //                 [
        //                     'fixed_cost' => CustomHelpers::parseNumber($request->fixedCost[$i]),
        //                     'variabel_cost' => CustomHelpers::parseNumber($request->variabelCost[$i]),
        //                     'total_cost' => CustomHelpers::parseNumber($totalCost),
        //                     'laba' => CustomHelpers::parseNumber($request->laba[$i]),
        //                     'harga_jual' => CustomHelpers::parseNumber($hargaJual),
        //                     'jasa_medis' => CustomHelpers::parseNumber($request->jasaMedis[$i]),
        //                     'tarif' => CustomHelpers::parseNumber($tarif),
        //                     'tarif_pembulatan' => ceil($tarif),
        //                     'user_id' => Auth::user()->id
        //                 ]
        //             );
        //             LogBilling::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
        //                 [
        //                     'pembayaran_total' => CustomHelpers::parseNumber($request->billingGrandtotal),
        //                     'pembayaran_diskon' => CustomHelpers::parseNumber($request->billingSetelahDiskon),
        //                     'pembayaran_bersih' => CustomHelpers::parseNumber($request->billingBayar)
        //                 ]
        //             );
        //             RiwayatPasienRepository::insertTotalCost($request->logPendaftaranId, $request->logidpasien[$i], CustomHelpers::parseNumber($request->subTotalPerLog[$i]));
        //         }

        //         $logType = RiwayatPasien::select('log_type')->where('log_pendaftaran_id', '=', $request->logPendaftaranId)->get();
        //         foreach ($logType as $tipe_log) {
        //             switch ($tipe_log->log_type) {
        //                 case "Rawat Inap":
        //                     LogRawatInap::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
        //                         [
        //                             'status' => 'Done'
        //                         ]
        //                     );
        //                     break;
        //                 case "Spesialis":
        //                     LogSpesialis::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
        //                         [
        //                             'status' => 'Done'
        //                         ]
        //                     );
        //                     break;
        //                 case "IGD":
        //                     LogIgd::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
        //                         [
        //                             'status' => 'Done'
        //                         ]
        //                     );
        //                     break;
        //                 case "Oral Screening":
        //                     LogOralScreening::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
        //                         [
        //                             'status' => 'Done'
        //                         ]
        //                     );
        //                     break;
        //                 default:
        //             }
        //         }
        //         RiwayatPasien::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
        //             [
        //                 'log_status' => 'Done'
        //             ]
        //         );
        //         DB::commit();
        //         $response = [
        //             'status' => true,
        //             'message' => 'Berhasil mengedit data'
        //         ];
        //     } catch (\Exception $e) {
        //         DB::rollback();
        //         $response = [
        //             'status' => false,
        //             'message' => 'Gagal mengedit data'
        //         ];
        //         throw $e;
        //     }
        // } else {
        //     try {
        //         DB::beginTransaction();
        //         LogBilling::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
        //             [
        //                 'pembayaran_total' => CustomHelpers::parseNumber($request->billingGrandtotal),
        //                 'pembayaran_diskon' => CustomHelpers::parseNumber($request->billingSetelahDiskon),
        //                 'pembayaran_bersih' => CustomHelpers::parseNumber($request->billingBayar)
        //             ]
        //         );
        //         $logType = RiwayatPasien::select('log_type')->where('log_pendaftaran_id', '=', $request->logPendaftaranId)->get();
        //         foreach ($logType as $tipe_log) {
        //             switch ($tipe_log->log_type) {
        //                 case "Rawat Inap":
        //                     LogRawatInap::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
        //                         [
        //                             'status' => 'Done'
        //                         ]
        //                     );
        //                     break;
        //                 case "Spesialis":
        //                     LogSpesialis::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
        //                         [
        //                             'status' => 'Done'
        //                         ]
        //                     );
        //                     break;
        //                 case "IGD":
        //                     LogIgd::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
        //                         [
        //                             'status' => 'Done'
        //                         ]
        //                     );
        //                     break;
        //                 case "Oral Screening":
        //                     LogOralScreening::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
        //                         [
        //                             'status' => 'Done'
        //                         ]
        //                     );
        //                     break;
        //                 default:
        //             }
        //         }
        //         RiwayatPasien::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
        //             [
        //                 'log_status' => 'Done'
        //             ]
        //         );
        //         DB::commit();
        //         $response = [
        //             'status' => true,
        //             'message' => 'Berhasil mengedit data'
        //         ];
        //     } catch (Exception $e) {
        //         DB::rollback();
        //         throw $e->getMessage();
        //     }
        // }
        dd(json_decode($request->data));
        return response()->json($request->data);
    }
}
