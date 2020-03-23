<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\PendaftaranRequest;
use App\Http\Responses\IgdFormResponse;
use App\Http\Responses\RadiologiFormResponse;
use App\MasterTeknikRadiologi;
use App\Repositories\LogRadiologiRepository;
use App\Http\Responses\SelectOptionResponse;
use App\Http\Responses\SpesialisFormResponse;
use App\Repositories\LogIgdRepository;
use App\Services\PendaftaranService;
use App\Services\IgdService;
use App\Services\RadiologiService;
use App\Pasien;
use App\LogPendaftaran;
use App\MasterInstalasi;
use App\MasterUnit;
use App\RiwayatPasien;
use App\MasterTindakan;
use App\LogOralScreening;
use App\Kamar;
use App\DefaultTerapiGigi;
use App\PasienPendidikan;
use App\PasienPekerjaan;
use App\Http\Responses\OralScreeningFormResponse;
use Carbon\Carbon;
use App\Karyawan;
use App\LogIgd;
use App\LogRawatInap;
use App\LogRadiologi;
use App\LogSpesialis;
use App\LogFarmasi;
use App\LogBilling;
use App\LogTindakan;
use App\Models\LogType;
use App\Repositories\LogFarmasiRepository;
use App\Repositories\LogOralScreeningRepository;
use App\Repositories\LogSpesialisRepository;
use App\Services\MasterDataService;
use Datatables;
use DB;
use Illuminate\Support\Facades\Log;
use View;
use Spipu\Html2Pdf\Html2Pdf;
use Illuminate\Support\Facades\Auth;


class PendaftaranController extends Controller
{
    protected $igdService;

    public function __construct(IgdService $igdService)
    {
        parent::__construct();
        $this->igdService = $igdService;
    }

    public function index()
    {
        $data['app'] = $this->app;

        return view('pages.pasien.pendaftaran', $data);
    }

    public function formPendaftaran(Request $request)
    {
        $instalasi              = MasterInstalasi::get();
        $unitRawatJalan         = MasterUnit::where('deleted_at', '=', null)
            ->whereHas(
                'master_departemen',
                function ($master_departemen) use ($request) {
                    $master_departemen->where('nama', '<>', 'Poli Penunjang');
                    $master_departemen->whereHas(
                        'master_instalasi',
                        function ($master_instalasi) use ($request) {
                            $master_instalasi->where('id', '=', $request->id);
                        }
                    );
                }
            )
            ->orderBy('unit', 'ASC')->get();
        $unitIgd         = MasterUnit::where('deleted_at', '=', null)
            ->whereHas(
                'master_departemen',
                function ($master_departemen) use ($request) {
                    $master_departemen->where('nama', '<>', 'Poli Penunjang');
                    $master_departemen->whereHas(
                        'master_instalasi',
                        function ($master_instalasi) use ($request) {
                            $master_instalasi->where('id', '=', $request->id);
                        }
                    );
                }
            )
            ->orderBy('unit', 'ASC')->get();
        $unitRawatInap         = MasterUnit::where('deleted_at', '=', null)
            ->whereHas(
                'master_departemen',
                function ($master_departemen) use ($request) {
                    $master_departemen->where('nama', '<>', 'Poli Penunjang');
                    $master_departemen->whereHas(
                        'master_instalasi',
                        function ($master_instalasi) use ($request) {
                            $master_instalasi->where('id', '=', $request->id);
                        }
                    );
                }
            )
            ->orderBy('unit', 'ASC')->first();
        $teknikRadiologiList    = MasterTeknikRadiologi::get();
        $pendidikanList         = PasienPendidikan::get();
        $pekerjaanList          = PasienPekerjaan::get();
        $id                     = $request->id;

        return view('pages.pasien.form_pendaftaran', compact('instalasi', 'unitIgd', 'unitRawatJalan', 'unitRawatInap', 'teknikRadiologiList', 'pendidikanList', 'pekerjaanList', 'id'));
    }

    public function showFormDetailPasien(Request $request)
    {
        $data['instalasi']    = MasterInstalasi::get();
        $data['unit']         = MasterUnit::where('deleted_at', '=', null)->get();
        $data['pasien']       = Pasien::where('id', '=', $request->id)->first();

        return view('pages.pasien.form_pasien_detail', $data);
    }

    public function dataPendaftaranPasien(Request $request)
    {
        $dataPendaftaranPasien = LogPendaftaran::with('pasien')->with('master_instalasi');
        return Datatables::of($dataPendaftaranPasien)
            ->addColumn(
                'instalasi',
                function ($dataPendaftaranPasien) {
                    $getRiwayatPasienList   = $dataPendaftaranPasien->riwayat_pasien;
                    $resultList             = '<b><u>' . $dataPendaftaranPasien->master_instalasi->nama . '</u></b><br>';
                    //$getStatus            = LogRadiologi::where('log_pendaftaran_id', '=', 'pendaftaran.id')->select('status');
                    //$dataStatus           = $getRiwayatPasienList->join('log_spesialis', 'riwayat_pasien.pasien_id', '=', 'log_spesialis.pasien_id')->select('log_spesialis.status')->get();

                    foreach ($getRiwayatPasienList as $riwayatPasienList) {
                        switch ($riwayatPasienList->log_type) {
                            case 'Oral Screening':
                                $getOralScreening = $dataPendaftaranPasien->log_oralscreening->first();
                                if ($getOralScreening) {
                                    if ($getOralScreening->status == "Ready") {
                                        $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> Oral Screening<br>';
                                    } else {
                                        $resultList .= '<i class="far fa-check-square" style="color: #0b690b;"></i> Oral Screening<br>';
                                    }
                                }
                                break;
                            case 'Spesialis':
                                $getSpesialis = $dataPendaftaranPasien->log_spesialis->first();

                                if ($getSpesialis) {
                                    if ($getSpesialis->status == "Ready") {
                                        $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->master_unit->unit . '<br>';
                                    } else {
                                        $resultList .= '<i class="far fa-check-square" style="color: #0b690b;"></i> ' . $riwayatPasienList->master_unit->unit . '<br>';
                                    }
                                }
                                break;
                            case 'Radiologi':
                                $getRadiologi = $dataPendaftaranPasien->log_radiologi->first();

                                if ($getRadiologi) {
                                    if ($getRadiologi->status == "Ready") {
                                        $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->master_unit->unit . $getRadiologi->id . '<br>';
                                    } else {
                                        $resultList .= '<i class="far fa-check-square" style="color: #0b690b;"></i> ' . $riwayatPasienList->master_unit->unit . $getRadiologi->id . '<br>';
                                    }
                                }
                                break;
                            case 'Rawat Inap':
                                $getRawatInap = $dataPendaftaranPasien->log_rawatinap->first();

                                if ($getRawatInap) {
                                    if ($getRawatInap->status == "Ready") {
                                        $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->master_unit->unit . '<br>';
                                    } else {
                                        $resultList .= '<i class="far fa-check-square" style="color: #0b690b;"></i> ' . $riwayatPasienList->master_unit->unit . '<br>';
                                    }
                                }
                                break;
                            case 'IGD':
                                $getIgd = $dataPendaftaranPasien->log_igd->first();

                                if ($getIgd) {
                                    if ($getIgd->status == "Ready") {
                                        $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->master_unit->unit . '<br>';
                                    } else {
                                        $resultList .= '<i class="far fa-check-square" style="color: #0b690b;"></i> ' . $riwayatPasienList->master_unit->unit . '<br>';
                                    }
                                }
                                break;
                        }
                    }
                    return $resultList;
                }
            )
            ->addColumn(
                'action',
                function ($dataPendaftaranPasien) {
                    return  '<a href="' . url('pendaftaran/' . $dataPendaftaranPasien->id) . '" class="btn btn-xs btn-round btn-success">
                            <i class="la flaticon-search-2"></i> 
                        </a>';
                }
            )
            ->addColumn(
                'action_modal',
                function ($dataPendaftaranPasien) {
                    return  '<a class="btn btn-xs btn-round btn-success btn-trig" 
                                    data-id="' . $dataPendaftaranPasien->pasien->id . '"
                                    data-iddaftar= "' . $dataPendaftaranPasien->id . '" 
                                    data-nopendaftaran="' . $dataPendaftaranPasien->nomor_pendaftaran . '" 
                                    data-norm="' . $dataPendaftaranPasien->pasien->nomor_rm . '"
                                    data-tglpendaftaran="' . $dataPendaftaranPasien->created_at . '"
                                    data-tgllhr="' . $dataPendaftaranPasien->pasien->tanggal_lahir . '"
                                    data-nama="' . $dataPendaftaranPasien->pasien->nama . '"
                                    data-kelamin="' . $dataPendaftaranPasien->pasien->kelamin . '"
                                    data-nikah="' . $dataPendaftaranPasien->pasien->status_pernikahan . '"
                                    data-telp="' . $dataPendaftaranPasien->pasien->telp . '"
                                    data-alamat="' . $dataPendaftaranPasien->pasien->alamat . '"
                                    data-kelurahan="' . $dataPendaftaranPasien->pasien->wilayah_kelurahan->nama . '"
                                    data-kecamatan="' . $dataPendaftaranPasien->pasien->wilayah_kelurahan->wilayah_kecamatan->nama . '"
                                    data-kota="' . $dataPendaftaranPasien->pasien->wilayah_kelurahan->wilayah_kecamatan->wilayah_kota->nama . '"
                                    data-provinsi="' . $dataPendaftaranPasien->pasien->wilayah_kelurahan->wilayah_kecamatan->wilayah_kota->wilayah_provinsi->nama . '"
                                    >
                    <i class="la flaticon-search-2"></i> 
                </a>';
                }
            )

            ->addIndexColumn()
            ->rawColumns(['action', 'instalasi', 'action_modal'])
            ->make(true);
    }

    public function createPendaftaranPasien(PendaftaranRequest $request, PendaftaranService $pendaftaranService)
    {
        try {
            DB::beginTransaction();
            $pendaftaranService->validateNewPasien($request);
            $pendaftaranId = $pendaftaranService->createPendaftaran($request);
            DB::commit();
            $data = LogPendaftaran::with('pasien')->where('id', $pendaftaranId)->first();
            $response = array(
                'status' => true,
                'pendaftaranId' => $pendaftaranId,
                'message' => 'Simpan data sukses.',
                'data'  => $data,
            );
        } catch (\Exception $exception) {
            DB::rollback();
            $response = array(
                'status' => false,
                'message' => 'Simpan data gagal.',
                'note' => $exception->getMessage(),
            );
        }

        return response()->json($response);
    }

    public function validasiKtp(Request $request)
    {
        $checkValidasiKtp = Pasien::where('ktp', '=', $request->id)->first();

        if ($checkValidasiKtp) {
            $response = array(
                'status' => false,
                'message' => 'KTP : ' . $request->id . ' sudah tersedia.',
                'note' => '<i class="icon-close" style="color: #f4516c;"></i>',
            );
        } else {
            $response = array(
                'status' => true,
                'message' => 'KTP belum tersedia.',
                'note' => '<i class="icon-check" style="color: #299781;"></i>',
            );
        }

        return response()->json($response);
    }

    public function validasiSim(Request $request)
    {
        $checkValidasiSim = Pasien::where('sim', '=', $request->id)->first();

        if ($checkValidasiSim) {
            $response = array(
                'status' => false,
                'message' => 'SIM : ' . $request->id . ' sudah tersedia.',
                'note' => '<i class="icon-close" style="color: #f4516c;"></i>',
            );
        } else {
            $response = array(
                'status' => true,
                'message' => 'SIM belum tersedia.',
                'note' => '<i class="icon-check" style="color: #299781;"></i>',
            );
        }

        return response()->json($response);
    }

    public function validasiPassport(Request $request)
    {
        $checkValidasiPassport = Pasien::where('passport', '=', $request->id)->first();

        if ($checkValidasiPassport) {
            $response = array(
                'status' => false,
                'message' => 'Passport : ' . $request->id . ' sudah tersedia.',
                'note' => '<i class="icon-close" style="color: #f4516c;"></i>',
            );
        } else {
            $response = array(
                'status' => true,
                'message' => 'Passport belum tersedia.',
                'note' => '<i class="icon-check" style="color: #299781;"></i>',
            );
        }

        return response()->json($response);
    }

    public function dataPasienSelectOption(Request $request)
    {
        $dataPasienSelectOption = Pasien::select('id', 'nm', 'almt', 'tgl_lhr', 'telp')
            ->where('del', '=', false)
            ->where(DB::raw('UPPER(nm)'), 'like', '%' . strtoupper($request->q) . '%')
            ->offset(0)
            ->limit($request->page)
            ->get();

        return new SelectOptionResponse($dataPasienSelectOption);
    }

    public function dataDetailPasien(Request $request)
    {
        $data_detail_pasien = Pasien::where('id', '=', $request->id)
            ->where('del', '=', false)
            ->first();

        return response()->json($data_detail_pasien);
    }

    public function getRiwayatPasienOralScreening(Request $request)
    {
        $getRiwayatPasienOralScreening = LogOralScreening::where('pasien_id', '=', $request->id)
            ->orderBy('datetime', 'desc')
            ->first();

        if ($getRiwayatPasienOralScreening) {
            $dateStart = Carbon::parse(date('Y-m-d H:i:s', strtotime($getRiwayatPasienOralScreening->datetime)));
            $dateNow = Carbon::now();

            $diff = $dateStart->diffInMonths($dateNow);
            if ($diff <= 3) {
                $response = array(
                    'status' => true,
                    'message' => 'Data ditemukan.',
                    'data' => $getRiwayatPasienOralScreening,
                    'selisih' => $diff,
                );
            } else {
                $response = array(
                    'status' => false,
                    'message' => 'Data ditemukan.',
                    'data' => $getRiwayatPasienOralScreening,
                    'selisih' => $diff,
                );
            }
        } else {
            $response = array(
                'status' => false,
                'message' => 'Data tidak ditemukan.',
                'data' => $getRiwayatPasienOralScreening,
            );
        }

        return response()->json($response);
    }

    public function detailKunjunganPasien(
        string $id,
        LogIgdRepository $logIgdRepository,
        LogRadiologiRepository $logRadiologiRepository,
        LogSpesialisRepository $logSpesialisRepository,
        LogOralScreeningRepository $logOralScreeningRepository,
        LogFarmasiRepository $logFarmasiRepository,
        MasterDataService $masterDataService
    ) {
        $logPendaftaran     = LogPendaftaran::where('id', '=', $id)->firstOrFail();
        $logSpesialisData   = LogSpesialis::where('log_pendaftaran_id', '=', $id)->where('deleted_at', '=', null)->where('status', '=', 'Ready')->get();
        $logIgdData         = LogIgd::where('log_pendaftaran_id', '=', $id)->where('deleted_at', '=', null)->where('status', '=', 'Ready')->count();
        $logRadiologiData   = LogRadiologi::where('log_pendaftaran_id', '=', $id)->where('deleted_at', '=', null)->where('status', '=', 'Ready')->count();
        $logFarmasi         = LogFarmasi::where('log_pendaftaran_id', '=', $id)->where('deleted_at', '=', null)->first();
        $logBilling         = LogBilling::where('log_pendaftaran_id', '=', $id)->where('deleted_at', '=', null)->get();
        $unitList           = MasterUnit::where('deleted_at', '=', null)->where('rujukan', '=', 'Aktif')->get();
        $dataRujukan        = array();
        $dataSpesialis      = array();
        $dataLog            = array();
        $dataLogId          = array();

        // Validasi rujukan apa saja yang sudah dilakukan
        foreach ($unitList as $unit) {
            if ($unit->unit == 'IGD') {
                if ($logIgdData != 0) {
                    $dataRujukan[] = $unit->id;
                }
            }
            if ($unit->unit == 'Radiologi') {
                if ($logRadiologiData != 0) {
                    $dataRujukan[] = $unit->id;
                }
            }
        }
        foreach ($logSpesialisData as $lsd) {
            $dataRujukan[] = $lsd->unit_id;
        }

        $teknikRadiologiList = MasterTeknikRadiologi::get();
        $form = array();
        $riwayatPasienList = array();
        foreach ($logPendaftaran->riwayat_pasien as $riwayatPasien) {
            switch ($riwayatPasien->log_type) {
                case LogType::IGD:
                    $dataSpesialis['nama'] = null;
                    $response = new IgdFormResponse(
                        $logIgdRepository->get($riwayatPasien->log_id),
                        $riwayatPasien
                    );
                    $dataLog[$riwayatPasien->log_id] = $riwayatPasien->log_type;
                    $dataLogId[] = $riwayatPasien->log_id;
                    $form[] = $response->toView();
                    $riwayatPasienList[] = $riwayatPasien;
                    break;

                case LogType::ORAL_SCREENING:
                    $dataSpesialis['nama'] = null;
                    $response = new OralScreeningFormResponse(
                        $logOralScreeningRepository->get($riwayatPasien->log_id),
                        $riwayatPasien
                    );
                    $dataLog[$riwayatPasien->log_id] = $riwayatPasien->log_type;
                    $dataLogId[] = $riwayatPasien->log_id;
                    $form[] = $response->toView();
                    $riwayatPasienList[] = $riwayatPasien;
                    break;

                case LogType::RADIOLOGI:
                    $dataSpesialis['nama'] = null;
                    $radiologiImage = $logRadiologiRepository->getImage($riwayatPasien->log_id);
                    $log = $logRadiologiRepository->get($riwayatPasien->log_id);
                    $response = new RadiologiFormResponse(
                        $log,
                        $riwayatPasien,
                        $radiologiImage
                    );
                    $dataLog[$riwayatPasien->log_id] = $riwayatPasien->log_type;
                    $dataLogId[] = $riwayatPasien->log_id;
                    $form[] = $response->toView();
                    $riwayatPasienList[] = $riwayatPasien;
                    break;

                case LogType::RAWAT_INAP:
                    $dataSpesialis['nama'] = null;
                    $dataDetail = LogRawatInap::where('id', '=', $riwayatPasien->log_id)->first();
                    $riwayatPasien = $riwayatPasien;
                    $dataLog[$riwayatPasien->log_id] = $riwayatPasien->log_type;
                    $dataLogId[] = $riwayatPasien->log_id;
                    if ($dataDetail->kamar_id == '') {
                        $kamarList      = Kamar::get();
                        $dokterList     = Karyawan::where('tipe', '=', 'Dokter')->get();
                        $karyawanList   = Karyawan::get();
                        $tindakanList   = MasterTindakan::where('type', '=', 'Rawat Inap')->get();
                        $form[]         = View::make('pages.rawat_inap.form_rawat_inap', compact('riwayatPasien', 'dataDetail', 'kamarList', 'dokterList', 'karyawanList', 'tindakanList'));
                    } else {
                        $karyawanList   = Karyawan::get();
                        $tindakanList   = MasterTindakan::where('type', '=', 'Rawat Inap')->get();
                        $form[]         = View::make('pages.rawat_inap.form_rawat_inap', compact('riwayatPasien', 'dataDetail', 'karyawanList', 'tindakanList'));
                    }
                    $riwayatPasienList[] = $riwayatPasien;
                    break;

                case LogType::SPESIALIS:
                    $dataSpesialis['nama'] = $riwayatPasien->master_unit->unit;
                    $response = new SpesialisFormResponse(
                        $logSpesialisRepository->get($riwayatPasien->log_id),
                        $riwayatPasien
                    );
                    $dataLog[$riwayatPasien->log_id] = $riwayatPasien->log_type;
                    $dataLogId[] = $riwayatPasien->log_id;
                    $form[] = $response->toView();
                    $riwayatPasienList[] = $riwayatPasien;
                    break;

                case LogType::FARMASI:
                    // $dataLog[$riwayatPasien->log_id] = $riwayatPasien->log_type;
                    // $dataLogId[] = $riwayatPasien->log_id;
                    $dataObat   = $logFarmasiRepository->getDataObat($logFarmasi->id);
                    $form[] = View::make('pages.farmasi.form_farmasi', compact('riwayatPasien', 'logFarmasi', 'dataSpesialis', 'dataObat'));
                    $riwayatPasienList[] = $riwayatPasien;
                    break;

                case LogType::BILLING:
                    // $logIdTersedia
                    $riwayatBilling = LogTindakan::whereIn('log_id', $dataLogId)->where('deleted_at', '=', null)->get();
                    $riwayatBillingLogId = LogTindakan::select('log_id')->whereIn('log_id', $dataLogId)->where('deleted_at', '=', null)->pluck('log_id')->toArray();
                    $logPendaftaranId = $id;
                    $riwayatFarmasi   = $logFarmasiRepository->getDataObat($logFarmasi->id);
                    $logBilling = LogBilling::where('log_pendaftaran_id', '=', $id)->first();
                    $form[] = View::make('pages.billing.form_billing', compact('riwayatPasien', 'riwayatBilling', 'dataLog', 'riwayatBillingLogId', 'logPendaftaranId', 'logBilling', 'riwayatFarmasi'));
                    $riwayatPasienList[] = $riwayatPasien;

                default:
                    // Nothing
            }
        }

        return view('pages.pasien.form_kunjungan_pasien', compact('form', 'riwayatPasienList', 'unitList', 'logPendaftaran', 'teknikRadiologiList', 'dataRujukan', 'logFarmasi', 'logBilling'));
    }

    public function subInstalasi(Request $request)
    {
        $response = array(
            'status' => true,
            'message' => 'Test Response',
            'note' => $request->id,
            'data' => '',
        );

        return response()->json($response);
    }


    public function pdfFormulir(Request $request)
    {

        $data['data']       = LogPendaftaran::where('id', '=', $request->id)->with('pasien.pasien_pekerjaan')->first();
        $data['dataDetail'] = json_decode($data['data']->information);
        $data['data']->printedBy        = Auth::user()->name;
        $data['data']->printDate        = date('d/m/Y H:i:s', strtotime(now()));
        $content        = view('pages.pasien.pdf_formulir_pendaftaran_pasien', $data)->render();
        $html2pdf       = new Html2Pdf('P', 'A4', 'en');
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }
}
