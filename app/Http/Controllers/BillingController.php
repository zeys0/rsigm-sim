<?php

namespace App\Http\Controllers;

use App\Services\DatatableService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

use Spipu\Html2Pdf\Html2Pdf;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;


use App\LogTindakan;
use App\LogTindakanKaryawan;
use App\LogBilling;
use App\LogRawatInap;
use App\LogRadiologi;
use App\LogSpesialis;
use App\LogIgd;
use App\LogFarmasi;
use App\Pasien;
use App\Karyawan;
use App\RiwayatPasien;
use App\User;


use App\Repositories\RiwayatPasienRepository;
use App\Repositories\LogFarmasiRepository;
use App\Repositories\BillingRepository;
use App\Repositories\LogPendaftaranRepository;
use App\Repositories\LogSpesialisRepository;
use App\Repositories\LogKlinikIntegrasiRepository;

use App\Helpers\CustomHelpers;
use App\LogBahan;
use App\LogBillingBayar;
use App\LogDeposit;
use App\LogKlinikIntegrasi;
use App\LogPendaftaran;
use App\Users;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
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
                $subTotalPerLog = 0;
                if (isset($request->fixedCost)) {
                    for ($i = 0; $i < count($request->logtindakanid); $i++) {
                        $totalCost = CustomHelpers::parseNumber($request->fixedCost[$i]) + CustomHelpers::parseNumber($request->variabelCost[$i]);
                        $hargaJual = $totalCost + CustomHelpers::parseNumber($request->laba[$i]);
                        $tarif = $hargaJual + CustomHelpers::parseNumber($request->jasaMedis[$i]);
                        $tarifPembulatan = ceil($tarif / 1000) * 1000;
                        $totalTarif = $tarifPembulatan * CustomHelpers::parseNumber($request->jumlah[$i]);
                        LogTindakan::where('id', '=', $request->logtindakanid[$i])
                            ->update(
                                [
                                    'fixed_cost'        => CustomHelpers::parseNumber($request->fixedCost[$i]),
                                    'variable_cost'     => CustomHelpers::parseNumber($request->variabelCost[$i]),
                                    'total_cost'        => CustomHelpers::parseNumber($totalCost),
                                    'laba'              => CustomHelpers::parseNumber($request->laba[$i]),
                                    'harga_jual'        => CustomHelpers::parseNumber($hargaJual),
                                    'jasa_medis'        => CustomHelpers::parseNumber($request->jasaMedis[$i]),
                                    'tarif'             => CustomHelpers::parseNumber($tarif),
                                    'tarif_pembulatan'  => CustomHelpers::parseNumber($tarifPembulatan),
                                    'jumlah'            => CustomHelpers::parseNumber($request->jumlah[$i]),
                                    'total_tarif'       => CustomHelpers::parseNumber($totalTarif),
                                    'user_id'           => Auth::user()->id
                                ]
                            );
                        $subTotalPerLog += $totalTarif;
                        RiwayatPasienRepository::insertTotalCost($request->logPendaftaranId, $request->logidpasien[$i], CustomHelpers::parseNumber($subTotalPerLog));
                    }
                } else {
                    for ($i = 0; $i < count($request->logtindakanid); $i++) {
                        RiwayatPasienRepository::insertTotalCost($request->logPendaftaranId, $request->logidpasien[$i], CustomHelpers::parseNumber($request->subTotalPerLog[$i]));
                    }

                    if (isset($request->cekDokterInterpretasi)) {
                        if($request->cekDokterInterpretasi == 'false') {
                            $response = [
                                'status' => false,
                                'message' => 'Dokter interpretasi pada radiologi belum diisi'
                            ];
                            return response()->json($response);
                        }
                    }

                    if($request->finalize == 1) {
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
                                case "Billing":
                                    LogBilling::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
                                        [
                                            'status' => 'Done'
                                        ]
                                    );
                                    break;
                                default:
                            }
                        }
                        RiwayatPasien::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->where('log_type', '!=', 'Radiologi')->where('log_type', '!=', 'Oral Screening')->update(
                            [
                                'log_status' => 'Done'
                            ]
                        );
                    }
                }

                // invoice pdf
                // $cetakPDF       = $this->cetakPDF( $dataLogId = $request->logidpasien[0], $dataPendaftaranId = $request->logPendaftaranId );
                $data['logPendaftaran'] = LogPendaftaran::where('id', $request->logPendaftaranId)->first();
                $content        = view('pages.billing.cetak_billing_pdf', $data)->render();
                $html2pdf       = new Html2Pdf('P', 'A4', 'en');
                ob_end_clean();
                $filename       = "invoice_billing" . date('ymdHis') . ".pdf";
                $html2pdf->writeHTML($content);
                $html2pdf->output(public_path('/pdf/'.$filename), 'F');

                // Send mail kami off kan karena terkendala auth emailnya
                // if (isset($request->isFromKlinikIntegrasi)) {
                //     $user = Users::where('id', $request->mahasiswaid)->first();
                //     if ($user != null) {
                //         $mail = [
                //             'filename' => $filename,
                //             'user' => $user
                //         ];

                //         if (round($user->deposit) <= 500000) {
                //             SendEmailServices::sendMailLimitTopUp($user->email, $mail);
                //         }
                //         $emailResult = SendEmailServices::sendMailBilling($user->email, $mail);
                //     }
                // }
                DB::commit();
                $response = [
                    'status'    => true,
                    'message'   => 'Berhasil mengedit data',
                    'final'     => $request->finalize == 1 ? true : false
                ];
            } catch (\Exception $e) {
                DB::rollback();
                $response = [
                    'status'    => false,
                    'message'   => 'Gagal mengedit data'
                ];
                throw $e;
            }
        } else {
            try {
                DB::beginTransaction();
                if (isset($request->isFromKlinikIntegrasi)) {
                    if ($request->dengan_deposit=='on') {
                        if (Users::where('id', '=', $request->mahasiswaid)->first()->deposit < (CustomHelpers::parseNumber($request->billingGrandtotal) - CustomHelpers::parseNumber($request->billingSetelahDiskon))) {
                            $response = [
                                'status' => false,
                                'message' => 'Maaf, saldo tidak cukup'
                            ];
                            return response()->json($response);
                        }

                        LogBilling::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
                            [
                                'pembayaran_total' => CustomHelpers::parseNumber($request->billingGrandtotal),
                                'pembayaran_diskon' => CustomHelpers::parseNumber($request->billingDiskon),
                                'pembayaran_bersih' => CustomHelpers::parseNumber($request->billingSetelahDiskon),
                                'pembayaran_jenis' => 'Debit',
                                'pembayaran_debit_bank' => 'Deposit',
                                'pembayaran_tunai' => CustomHelpers::parseNumber($request->billingBayar),
                                'pembayaran_debit_nominal' => CustomHelpers::parseNumber($request->billingBayarDeposit),
                                'pembayaran_status' => 'Done'
                            ]
                        );

                        LogDeposit::create(
                            [
                                'mahasiswa_id' => $request->mahasiswaid,
                                'log_type' => 'Billing',
                                'log_table' => 'log_billing',
                                'log_id' => LogBilling::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->first()->id,
                                'deposit_out' => CustomHelpers::parseNumber($request->billingBayarDeposit),
                                'tanggal' => now(),
                                'user_id' => Auth()->user()->id
                            ]
                        );
                        Users::where('id', '=', $request->mahasiswaid)->decrement('deposit', CustomHelpers::parseNumber($request->billingSetelahDiskon));
                    } else {
                        LogBilling::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
                            [
                                'pembayaran_total' => CustomHelpers::parseNumber($request->billingGrandtotal),
                                'pembayaran_diskon' => CustomHelpers::parseNumber($request->billingDiskon),
                                'pembayaran_bersih' => CustomHelpers::parseNumber($request->billingSetelahDiskon),
                                'pembayaran_jenis' => 'Debit',
                                'pembayaran_debit_bank' => 'Deposit',
                                'pembayaran_tunai' => CustomHelpers::parseNumber($request->billingBayar),
                                'pembayaran_debit_nominal' => CustomHelpers::parseNumber($request->billingBayarDeposit),
                                'pembayaran_status' => 'Done'
                            ]
                        );
                    }
                } else {
                    LogBilling::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
                        [
                            'pembayaran_total' => CustomHelpers::parseNumber($request->billingGrandtotal),
                            'pembayaran_diskon' => CustomHelpers::parseNumber($request->billingDiskon),
                            'pembayaran_bersih' => CustomHelpers::parseNumber($request->billingSetelahDiskon),
                            'pembayaran_jenis' => 'Tunai',
                            'pembayaran_debit_bank' => '',
                            'pembayaran_tunai' => CustomHelpers::parseNumber($request->billingBayar),
                            'pembayaran_debit_nominal' => CustomHelpers::parseNumber($request->billingBayarDeposit),
                            'pembayaran_status' => 'Done'
                        ]
                    );
                }

                if($request->finalize == 1) {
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
                            case "Billing":
                                    LogBilling::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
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
                }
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
    public function cetakPDF( $dataLogId, $dataPendaftaranId )
    {
        $dataLogId = explode(",", $dataLogId);
        $logFarmasiId = LogFarmasi::where('log_pendaftaran_id', '=', $dataPendaftaranId)->where('deleted_at', '=', null)->first();
        $riwayatFarmasi = new LogFarmasiRepository();
        $data['data'] = LogTindakan::whereIn('log_id', $dataLogId)->where('log_pendaftaran_id', $dataPendaftaranId)->where('deleted_at', '=', null)->get();
        $data['data']->riwayatBillingLogId = LogTindakan::select('log_id')->whereIn('log_id', $dataLogId)->where('deleted_at', '=', null)->pluck('log_id')->toArray();
        $data['data']->logBilling = LogBilling::where('log_pendaftaran_id', '=', $dataPendaftaranId)->with('pasien')->with('logPendaftaran')->first();
        $klinikIntegrasiId = LogKlinikIntegrasi::where('log_pendaftaran_id', $dataPendaftaranId)->where('deleted_at', null)->first();
        $data['data']->bahanList = ($klinikIntegrasiId != null) ? LogBahan::where('log_id', $klinikIntegrasiId->id)->where('deleted_at', null)->get() : null;
        $data['data']->dataLogId = $dataLogId;
        $totalHargaTindakan = 0;
        $totalHargaFarmasi = 0;
        $dokterid = [];
        $dokterName = [];
        $mahasiswaid = [];
        $mahasiswaName = [];

        if ($data['data'] == null) {
            return redirect()->back();
        }

        if ($klinikIntegrasiId != null) {
            $dokterid[] = LogKlinikIntegrasi::where('log_pendaftaran_id', $dataPendaftaranId)->pluck('supervisor_id', 'mahasiswa_id');
        } else {
            $listRiwayatPasien = RiwayatPasien::where('log_pendaftaran_id', $dataPendaftaranId)
                ->where(
                    function ($queryOfLogType) {
                        $queryOfLogType->orWhere('log_type', '=', 'IGD');
                        $queryOfLogType->orWhere('log_type', '=', 'Spesialis');
                        $queryOfLogType->orWhere('log_type', '=', 'Rawat Inap');
                        $queryOfLogType->orWhere('log_type', '=', 'Radiologi');
                    }
                )
                ->get();
            foreach ($listRiwayatPasien as $listRiwayatPasien) {
                switch ($listRiwayatPasien->log_type) {
                    case 'IGD':
                        $dokterid[] = LogIgd::where('log_pendaftaran_id', '=', $dataPendaftaranId)->pluck('dokter_id');
                        break;
                    case 'Spesialis':
                        $dokterid[] = LogSpesialis::where('log_pendaftaran_id', '=', $dataPendaftaranId)->pluck('dokter_id');
                        break;
                    case 'Rawat Inap':
                        $dokterid[] = LogRawatInap::where('log_pendaftaran_id', '=', $dataPendaftaranId)->pluck('dokter_id');
                        break;
                    case 'Radiologi':
                        $dokter_interpretasi = LogRadiologi::where('log_pendaftaran_id', $dataPendaftaranId)->pluck('dokter_id');
                        if($dokter_interpretasi == null){
                            $information = LogRadiologi::where('log_pendaftaran_id', $dataPendaftaranId)->pluck('information');
                            try {
                                $dokterid[] = json_decode($information[0])->dokter_interpretasi;
                            } catch (\Exception $e) {
                            }
                        } else {
                            $dokterid[] = $dokter_interpretasi;
                        }
                        break;
                    default:
                        $dokterid[] = 'Belum ditentukan';
                }
            }
        }

        foreach ($data['data'] as $dataTindakan) {
            $totalHargaTindakan += $dataTindakan->total_tarif;
        }

        if ($logFarmasiId <> null) {
            $data['data']->riwayatFarmasi = $riwayatFarmasi->getDataObat($logFarmasiId->id);
        } else {
            $data['data']->riwayatFarmasi = [];
        }

        if ($logFarmasiId <> null) {
            foreach ($data['data']->riwayatFarmasi as $dataFarmasi) {
                $totalHargaFarmasi += $dataFarmasi->harga_jual;
            }
        }

        foreach ($dokterid as $dokter) {
            foreach ($dokter as $idMahasiswa=>$idDokter){
                if ($idMahasiswa != 0)
                {
                    $mahasiswaName[] = Karyawan::where('id', '=', $idMahasiswa)->pluck('name');
                }
                $dokterName[] = Karyawan::where('id', '=', $idDokter)->pluck('name');
            }
        }

        $hargaSetelahDiskon = $data['data']->logBilling->pembayaran_bersih;

        $data['data']->totalTindakan = $totalHargaTindakan;
        $data['data']->totalFarmasi = $totalHargaFarmasi;
        $data['data']->totalSetelahDiskon = $hargaSetelahDiskon;

        $terbilang = new Terbilang;
        $data['data']->hargaTerbilang = $terbilang->make($hargaSetelahDiskon);
        $data['data']->namaKasir = Auth::user()->name;
        $data['data']->namaDokter =  str_replace(['[', '"', ']'], '', implode(',', $dokterName));
        $data['data']->namaMahasiswa =  str_replace(['[', '"', ']'], '', implode(',', $mahasiswaName));
        $data['dataDetail'] = json_decode($data['data']);

        return $data;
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
        // $cetakPDF   = $this->cetakPDF( $dataLogId = $request->dataLogId, $dataPendaftaranId = $request->id );
        $data['logPendaftaran'] = LogPendaftaran::where('id', $request->id)->first();
        $content    = view('pages.billing.cetak_billing_pdf', $data)->render();
        $html2pdf   = new Html2Pdf('P', 'A4', 'en');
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
        return view('pages.billing.data_billing');
    }

    /**
     * Get data billing
     *
     * @param DatatableService  $datatableService  men-generate datatable
     * @param BillingRepository $billingRepository men-generate data
     * @param Request           $request           menerima data
     *
     * @return datatable
     */
    public function getDataBilling(DatatableService $datatableService, BillingRepository $billingRepository, Request $request)
    {
        $listDataBilling = $billingRepository->getDataBilling();

        return Datatables::of($listDataBilling)
            ->addColumn(
                'no_rm',
                function ($listDataBilling) {
                    return $listDataBilling->nomor_rm;
                }
            )
            ->addColumn(
                'nama',
                function ($listDataBilling) {
                    return $listDataBilling->nama;
                }
            )
            ->addColumn(
                'kelamin',
                function ($listDataBilling) {
                    return $listDataBilling->kelamin;
                }
            )
            ->addColumn(
                'datetime',
                function ($listDataBilling) use ($request) {
                    return date('Y-m-d', strtotime($listDataBilling->datetime));
                }
            )
            ->addColumn(
                'grand_total',
                function ($listDataBilling) use ($request) {
                    return number_format($listDataBilling->grand_total);
                }
            )
            ->addColumn(
                'action',
                function ($listDataBilling) use ($request) {
                    if (isset($request->is_admin)) {
                        return '<a href="' . url("billingAdmin/" . $listDataBilling->log_pendaftaran_id) . '" class="btn btn-xs btn-round btn-success">
                                    <i class="la flaticon-search-2"></i>
                                </a>';
                    } else {
                        return '<a href="' . url("pendaftaran/" . $listDataBilling->log_pendaftaran_id) . '" class="btn btn-xs btn-round btn-success">
                                    <i class="la flaticon-search-2"></i>
                                </a>';
                    }
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function billingAdmin()
    {
        return view('pages.billing.admin_billing_edit');
    }

    public function report()
    {
        return view('pages.billing.billing_report');
    }

    public function checkTagihan()
    {
        return view('pages.billing.check_tagihan_mahasiswa');
    }

    public function getDataTagihanMahasiswa(Request $request)
    {
        $mahasiswaId = $request->mahasiswaId;
        $data = DB::select(
            "SELECT a.id, a.mahasiswa_id, a.tanggal, a.`status`, a.created_at,
                c.nomor_pendaftaran, d.nomor_rm, d.nama AS nama_pasien,
                b.id as billing_id, b.pembayaran_status, a.log_pendaftaran_id,
                SUM(e.total_cost) AS tagihan
            FROM log_klinik_integrasi a
                INNER JOIN log_pendaftaran c ON a.log_pendaftaran_id=c.id
                INNER JOIN log_billing b ON a.log_pendaftaran_id=b.log_pendaftaran_id
                INNER JOIN pasien d ON a.pasien_id=d.id
                INNER JOIN riwayat_pasien e ON a.log_pendaftaran_id=e.log_pendaftaran_id
            WHERE b.pembayaran_status is null AND a.mahasiswa_id=$mahasiswaId
            GROUP BY a.id, a.mahasiswa_id, a.tanggal, a.`status`, a.created_at,
                c.nomor_pendaftaran, d.nomor_rm, d.nama,
                b.id , b.pembayaran_status, a.log_pendaftaran_id;"
        );
        return Datatables::of($data)
            ->addColumn(
                'created_at',
                function ($data) {
                    return Carbon::parse($data->created_at)->locale('id')->isoFormat('Do MMMM YYYY');
                }
            )
            ->addColumn(
                'total_tagihan',
                function ($data) {
                    return number_format($data->tagihan);
                }
            )
            ->addColumn(
                'action',
                function ($data) {
                    return  '<a href="/pendaftaran/' . $data->log_pendaftaran_id . '" class="btn btn-xs btn-round btn-success">
                            <i class="la flaticon-search-2"></i>
                        </a>';
                }
            )
            ->addIndexColumn()
            ->make(true);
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
    public function getListReportData(Request $request)
    {
        $data = LogBilling::whereHas(
            'riwayat_pasien',
            function ($query) {
                $query->where('log_status', 'Done');
            }
        )
        ->when(
            $request->filter_pasien,
            function ($query2) use ($request) {
                $query2->where('pasien_id', $request->filter_pasien);
            }
        )
        ->where(DB::raw('LEFT(created_at,10)'), '>=', date('Y-m-d', strtotime($request->tanggal_awal)))
        ->where(DB::raw('LEFT(created_at,10)'), '<=', date('Y-m-d', strtotime($request->tanggal_akhir)))
        ->with(['logPendaftaran', 'pasien']);

        return Datatables::of($data)
            ->addColumn(
                'action',
                function ($data) {
                    return  '<a href="/pendaftaran/' . $data->log_pendaftaran_id . '" class="btn btn-xs btn-round btn-success">
                            <i class="la flaticon-search-2"></i>
                        </a>';
                }
            )
            ->rawColumns(['action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function getDataFormKlinikIntegrasi(Request $request)
    {
        try {
            $rekamMedis         = $this->httpRequest("http://103.28.220.98:8084/?mahasiswa_id=" . $request->mahasiswa_id);
            $rekamMedisResult   = json_decode($rekamMedis, true);

            // check ketersediaan data mahasiswa
            $checkMahasiswa = User::where('username', '=', $rekamMedisResult['data']['username'])
                ->orWhere('email', '=', $rekamMedisResult['data']['email'])
                ->first();

            if ($checkMahasiswa == null) {
                $resultCreateMahasiswa  = user::create(
                    [
                        'username'          => $rekamMedisResult['data']['id'],
                        'name'              => $rekamMedisResult['data']['display_name'],
                        'email'             => $rekamMedisResult['data']['email'],
                        'password'          => bcrypt($rekamMedisResult['data']['id']),
                        'users_groups_id'   => 2,
                        'tipe'              => 'Mahasiswa'
                    ]
                );
            }

            foreach ($rekamMedisResult['data']['rekam_medis'] as $listRekamMedis) {
                $checkPasien        = Pasien::where('nomor_rm', '=', $listRekamMedis['pasien'][0]['no_pasien'])->first();
                if ($checkPasien == null) {
                    switch ($listRekamMedis['pasien'][0]['status_pernikahan']) {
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
                            'nama'              => $listRekamMedis['pasien'][0]['nama'],
                            'nomor_rm'          => $listRekamMedis['pasien'][0]['no_pasien'],
                            'alamat'            => $listRekamMedis['pasien'][0]['alamat'],
                            'agama'             => $listRekamMedis['pasien'][0]['agama'],
                            'golongan_darah'    => ($listRekamMedis['pasien'][0]['goldarah'] == null ? 'Tidak Tahu' : $listRekamMedis['pasien'][0]['goldarah']),
                            'tanggal_lahir'     => date('Y-m-d', strtotime($listRekamMedis['pasien'][0]['tanggal_lahir'])),
                            'kelamin'           => $listRekamMedis['pasien'][0]['jenis_kelamin'],
                            'status_pernikahan' => $status_nikah,
                            'pekerjaan'         => $listRekamMedis['pasien'][0]['pekerjaan'],
                            'telp'              => $listRekamMedis['pasien'][0]['telp'],
                            'ktp'               => (($listRekamMedis['pasien'][0]['identitas'] == 'ktp') ? $listRekamMedis['pasien'][0]['identitas_nomor'] : ''),
                            'sim'               => (($listRekamMedis['pasien'][0]['identitas'] == 'sim') ? $listRekamMedis['pasien'][0]['identitas_nomor'] : ''),
                            'passport'          => (($listRekamMedis['pasien'][0]['identitas'] == 'passport') ? $listRekamMedis['pasien'][0]['identitas_nomor'] : ''),
                            'alergi'            => '~',
                            'pekerjaan_id'      => 1,
                            'pendidikan_id'     => 1,
                            'kelurahan_id'      => 3374090013,
                            'old_id'            => $listRekamMedis['pasien'][0]['idpasien']
                        ]
                    );
                }
            }

            $response       = array(
                'mahasiswa_check'   => !empty($checkMahasiswa) ? $checkMahasiswa : $resultCreateMahasiswa,
                'api_result'        => $rekamMedisResult
            );
        } catch (\Exception $e) {
            throw $e;
            $response = [
                'error' => $e->getMessage()
            ];
        }

        return response()->json($response);
    }

    public function httpRequest($url)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.8.1.13) Gecko/20080311 Firefox/2.0.0.13');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $output = curl_exec($ch);
        curl_close($ch);
        return $output;
    }

    public function getDataPasien(Request $request)
    {
        $dataPasien        = $this->httpRequest("http://103.28.220.98:8084/mahasiswa?q=" . $request->q . "&page=" . $request->page);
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

    public function validationFormKlinikIntegrasi(Request $request)
    {
        $idodontogram    = $request->idodontogram;
        $this->LogPendaftaranRepository = new LogPendaftaranRepository;

        if ($this->LogPendaftaranRepository->checkReferensiId($idodontogram) == false) {
            $response = [
                'status' => false,
                'message' => 'Data sudah pernah di import'
            ];
        } else {
            $response = [
                'status' => true,
                'message' => 'Data Bisa di import'
            ];
        }

        return response()->json($response);
    }

    public function createBillingKlinikIntegrasi(Request $request)
    {
        $this->billingService->createLogBilling($pendaftaranId, 17, $pasienId);
    }

    public function createFormKlinikIntegrasi(Request $request)
    {
        $dataKlinikIntegrasi    = (json_decode($request->data));
        $this->LogPendaftaranRepository = new LogPendaftaranRepository;
        $this->RiwayatPasienRepository  = new RiwayatPasienRepository;
        $this->BillingRepository        = new BillingRepository;
        $this->LogSpesialisRepository   = new LogSpesialisRepository;
        $this->LogKlinikIntegrasiRepository   = new LogKlinikIntegrasiRepository;

        if ($this->LogPendaftaranRepository->checkReferensiId($dataKlinikIntegrasi[0]->idodontogram) == false) {
            $response = [
                'status' => false,
                'message' => 'Data sudah pernah di import'
            ];
            return redirect('billing')->with('error', $response['message']);
        } else {

            $pasienId               = Pasien::where('old_id', '=', $dataKlinikIntegrasi[1]->idpasien)->first();

            try {
                DB::beginTransaction();
                //Create Pendaftaran & Riwayat Pasien
                $pendaftaranId = $this->LogPendaftaranRepository->create(
                    $pasienId->id,
                    4,                                      // Masuk ke Instalasi Klinik Integrasi => 4
                    17,                                     // Billing
                    array(),                                // Array kosong
                    $dataKlinikIntegrasi[1]->idodontogram   // referensi id
                )->id;

                $this->RiwayatPasienRepository->create(
                    $pendaftaranId,
                    17,
                    $pasienId->id,
                    '',
                    'Pendaftaran',
                    'log_pendaftaran',
                    $pendaftaranId,
                    '',
                    'DONE'
                );

                $klinikIntegrasiId = $this->LogKlinikIntegrasiRepository->importData($pendaftaranId, $dataKlinikIntegrasi[1])->id;

                $totalBilling   = 0;
                foreach ($dataKlinikIntegrasi as $dataTindakan) {
                    // Simpan Tindakan
                    $LogTindakanId = LogTindakan::create(
                        [
                            'log_pendaftaran_id' => $pendaftaranId,
                            'log_type'          => 'Klinik Integrasi',
                            'log_table'         => 'log_klinik_integrasi',
                            'log_id'            => $klinikIntegrasiId,
                            'pasien_id'         => $pasienId->id,
                            'tindakan_id'       => 0,
                            'tarif_jenis_id'    => 3,
                            'keterangan'        => '-',
                            'kode_tindakan'     => 0,
                            'nama_tindakan'     => $dataTindakan->nama_biaya,
                            'nama_tarif_jenis'  => 'Tarif DGM',
                            'fixed_cost'        => $dataTindakan->harga_akhir,
                            'variable_cost'     => 0,
                            'total_cost'        => $dataTindakan->harga_akhir,
                            'laba'              => 0,
                            'harga_jual'        => $dataTindakan->harga_akhir,
                            'jasa_medis'        => 0,
                            'tarif'             => $dataTindakan->harga_akhir,
                            'tarif_pembulatan'  => $dataTindakan->harga_akhir,
                            'user_id'           => Auth::user()->id
                        ]
                    )->id;

                    $mahasiswaID            = User::where('username', '=', $dataTindakan->operator_id)->first();

                    LogTindakanKaryawan::create(
                        [
                            'log_tindakan_id'   => $LogTindakanId,
                            'karyawan_id'       => $mahasiswaID->id,
                            'sebagai'           => 'Dokter Umum'
                        ]
                    );

                    $totalBilling += $dataTindakan->harga_akhir;
                }


                $this->RiwayatPasienRepository->create(
                    $pendaftaranId,
                    3,
                    $pasienId->id,
                    '',
                    'Klinik Integrasi',
                    'log_klinik_integrasi',
                    $klinikIntegrasiId,
                    '',
                    'DONE',
                    $totalBilling
                );

                //Create Billing & Riawayat Pasien
                $billingId = $this->BillingRepository->create(
                    $pendaftaranId,
                    $pasienId->id
                );

                $this->RiwayatPasienRepository->create(
                    $pendaftaranId,
                    17,
                    $pasienId->id,
                    '',
                    'Billing',
                    'log_billing',
                    $billingId,
                    ''
                );
                //Create Billing & Riawayat Pasien
                DB::commit();
            } catch (\Exception $e) {
                dd($e);
                DB::rollback();
                $response = [
                    'status'    => false,
                    'message'   => $e->getMessage(),
                    'note'      => $e->getMessage()
                ];
                return redirect('billing')->with('error', $response['message']);
            }

            return redirect(url('pendaftaran/' . $pendaftaranId));
        }
    }

    public function insertPembayaran(Request $request)
    {
        // dd($request);
        try {
            DB::beginTransaction();
            if ($request->dengan_deposit) {
                if (Users::where('id', '=', $request->mahasiswa_id)->first()->deposit < (CustomHelpers::parseNumber($request->pembayaran_bersih))) {
                    $response = [
                        'status' => false,
                        'message' => 'Maaf, saldo tidak cukup'
                    ];
                    return response()->json($response);
                }

                LogBillingBayar::create(
                    [
                        'log_pendaftaran_id' => $request->log_pendaftaran_id,
                        'log_billing_id' => $request->log_billing_id,
                        'pasien_id' => $request->pasien_id,
                        'pembayaran_tanggal' => Date::now(),
                        'pembayaran_total' => CustomHelpers::parseNumber($request->pembayaran_total),
                        'pembayaran_diskon' => CustomHelpers::parseNumber($request->pembayaran_diskon),
                        'pembayaran_bersih' => CustomHelpers::parseNumber($request->pembayaran_bersih),
                        'pembayaran_jenis' => 'Debit',
                        'pembayaran_debit_bank' => 'Deposit',
                        'pembayaran_tunai' => 0,
                        'pembayaran_debit_nominal' => CustomHelpers::parseNumber($request->pembayaran_non_tunai),
                        'pembayaran_status' => 'Done',
                    ]
                );

                $total = LogBillingBayar::where('log_pendaftaran_id', '=', $request->log_pendaftaran_id)->where('log_billing_id', '=', $request->log_billing_id)
                    ->sum(DB::raw('pembayaran_debit_nominal + pembayaran_tunai'));

                LogBilling::where('id', $request->log_billing_id)->update(
                    [
                        'pembayaran_total' => CustomHelpers::parseNumber($request->pembayaran_total),
                        'pembayaran_diskon' => CustomHelpers::parseNumber($request->pembayaran_diskon),
                        'pembayaran_bersih' => CustomHelpers::parseNumber($request->pembayaran_bersih),
                        'total_bayar' => $total
                    ]
                );

                LogDeposit::create(
                    [
                        'mahasiswa_id' => $request->mahasiswa_id,
                        'log_type' => 'Billing',
                        'log_table' => 'log_billing',
                        'log_id' => $request->log_billing_id,
                        'deposit_out' => CustomHelpers::parseNumber($request->pembayaran_non_tunai),
                        'tanggal' => now(),
                        'keterangan' => 'Pembayaran Kunjungan',
                        'user_id' => Auth()->user()->id
                    ]
                );

                Users::where('id', '=', $request->mahasiswa_id)->decrement('deposit', CustomHelpers::parseNumber($request->pembayaran_non_tunai));

            } else {
                // dd('cek tunai');
                LogBillingBayar::create(
                    [
                        'log_pendaftaran_id' => $request->log_pendaftaran_id,
                        'log_billing_id' => $request->log_billing_id,
                        'pasien_id' => $request->pasien_id,
                        'pembayaran_tanggal' => Date::now(),
                        'pembayaran_total' => CustomHelpers::parseNumber($request->pembayaran_total),
                        'pembayaran_diskon' => CustomHelpers::parseNumber($request->pembayaran_diskon),
                        'pembayaran_bersih' => CustomHelpers::parseNumber($request->pembayaran_bersih),
                        'pembayaran_jenis' => 'Tunai',
                        'pembayaran_debit_bank' => '',
                        'pembayaran_tunai' => CustomHelpers::parseNumber($request->pembayaran_tunai),
                        'pembayaran_debit_nominal' => 0,
                        'pembayaran_status' => 'Done',
                    ]
                );

                $total = LogBillingBayar::where('log_pendaftaran_id', '=', $request->log_pendaftaran_id)->where('log_billing_id', '=', $request->log_billing_id)
                    ->sum(DB::raw('pembayaran_debit_nominal + pembayaran_tunai'));

                LogBilling::where('id', $request->log_billing_id)->update(
                    [
                        'pembayaran_total' => CustomHelpers::parseNumber($request->pembayaran_total),
                        'pembayaran_diskon' => CustomHelpers::parseNumber($request->pembayaran_diskon),
                        'pembayaran_bersih' => CustomHelpers::parseNumber($request->pembayaran_bersih),
                        'total_bayar' => $total
                    ]
                );
            }
            DB::commit();
            $response = [
                'status' => true,
                'message' => 'Pembayaran berhasil disimpan'
            ];
        } catch (\Exception $e) {
            DB::rollback();
            $response = [
                'status'    => false,
                'message'   => $e->getMessage(),
                'note'      => $e->getMessage()
            ];
        }

        return response()->json($response);
    }
}
