<?php

namespace App\Http\Controllers;

use App\Services\DatatableService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Repositories\RiwayatPasienRepository;
use Exception;
use App\LogTindakan;
use App\LogBilling;
use App\LogRawatInap;
use App\LogSpesialis;
use App\LogIgd;
use App\LogFarmasi;
use App\LogOralScreening;
use App\Pasien;
use Spipu\Html2Pdf\Html2Pdf;
use App\RiwayatPasien;
use Illuminate\Support\Facades\Auth;
use App\Helpers\CustomHelpers;
use Riskihajar\Terbilang\Terbilang;
use App\Repositories\LogFarmasiRepository;
use Yajra\DataTables\DataTables;
use App\Repositories\BillingRepository;
use App\Karyawan;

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
    public function index(BillingRepository $billingRepository)
    {
        // $listDataDone = [];
        // $logPendaftaranId = $billingRepository->getLogPendaftaranIdFromBilling('Ready');
        // for ($indexId = 0; $indexId < count($logPendaftaranId); $indexId++) {
        //     $billingId = $billingRepository->getReadyBillingId($logPendaftaranId[$indexId]->log_pendaftaran_id);
        //     if (!empty($billingId)) {
        //         $listDataDone[$indexId] = $billingId[0]->log_pendaftaran_id;
        //     }
        // }
        // $listDataBilling = $billingRepository->getListBilling($listDataDone)->get();

        // foreach ($listDataBilling as $list){
        //     $total =  DB::select("SELECT SUM(tarif_pembulatan) as total FROM log_tindakan WHERE pasien_id = $list->pasien_id and deleted_at IS NULL and log_id IN (SELECT log_id FROM riwayat_pasien WHERE log_pendaftaran_id = $list->log_pendaftaran_id and log_type NOT IN ('Farmasi', 'Billing'))");
        //     echo $total[0]->total ?: 'jdhgv';
        // } die;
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
        $logPendaftaranId = $billingRepository->getLogPendaftaranIdFromBilling('Ready');
        for ($indexId = 0; $indexId < count($logPendaftaranId); $indexId++) {
            $billingId = $billingRepository->getReadyBillingId($logPendaftaranId[$indexId]->log_pendaftaran_id);
            if (!empty($billingId)) {
                $listDataDone[$indexId] = $billingId[0]->log_pendaftaran_id;
            }
        }
        $listDataBilling = $billingRepository->getListBilling($listDataDone)->get();

        return Datatables::of($listDataBilling)
            ->addColumn(
                'action',
                function ($listDataBilling) {
                    return  '<a href="'.url("pendaftaran/" . $listDataBilling->id).'" class="btn btn-xs btn-round btn-success">
                            <i class="la flaticon-search-2"></i>
                        </a>';
                }
            )
            ->addColumn(
                'grandTotal',
                function ($listDataBilling) {
                    $tarif =  DB::select("SELECT SUM(tarif_pembulatan) as total FROM log_tindakan WHERE pasien_id = $listDataBilling->pasien_id and deleted_at IS NULL and log_id IN (SELECT log_id FROM riwayat_pasien WHERE log_pendaftaran_id = $listDataBilling->log_pendaftaran_id and log_type NOT IN ('Farmasi', 'Billing'))");
                    $total = $tarif[0]->total ? $tarif[0]->total : '0';
                    return 'Rp' . number_format($total);
                }
            )
            ->addIndexColumn()
            ->make(true);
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
        $listDataDone = [];
        $logPendaftaranId = $billingRepository->getLogPendaftaranIdFromBilling('Done');
        for ($indexId = 0; $indexId < count($logPendaftaranId); $indexId++) {
            $billingId = $billingRepository->getDoneBillingId($logPendaftaranId[$indexId]->log_pendaftaran_id);
            if (!empty($billingId)) {
                $listDataDone[$indexId] = $billingId[0]->log_pendaftaran_id;
            }
        }

        $listReportData = $billingRepository->getListDataReport($request->tanggal_awal, $request->tanggal_akhir, $request->filter_pasien, $listDataDone)->get();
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
        $rekamMedisResult  = json_decode($rekamMedis, TRUE);

        if ($rekamMedisResult['error']==false) {
            $checkPasien    = Pasien::where('id', '=', $rekamMedisResult['data']['idpasien'])->get();
        } else {
            $checkPasien    = '';
        }
        
        $response       = array(
            'pasien_chack'      => $checkPasien,
            'mahasiswa_check'   => '',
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
}
