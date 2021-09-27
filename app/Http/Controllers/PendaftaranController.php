<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests\PendaftaranRequest;
use App\Http\Requests\PendaftaranLuarRequest;
use App\Http\Responses\IgdFormResponse;
use App\Http\Responses\RadiologiFormResponse;
use App\Http\Responses\SelectOptionResponse;
use App\Http\Responses\SpesialisFormResponse;
use App\Http\Responses\KlinikIntegrasiFormResponse;
use App\Http\Responses\OralScreeningFormResponse;

use App\Repositories\LogRadiologiRepository;
use App\Repositories\LogIgdRepository;
use App\Repositories\LogFarmasiRepository;
use App\Repositories\LogOralScreeningRepository;
use App\Repositories\LogSpesialisRepository;
use App\Repositories\LogKlinikIntegrasiRepository;
use App\Repositories\LogPendaftaranRepository;

use App\Services\PendaftaranService;
use App\Services\IgdService;
use App\Services\MasterDataService;
use App\Helpers\CustomHelpers;

use App\Users;
use App\Pasien;
use App\LogPendaftaran;
use App\LogPendaftaranTemp;
use App\MasterInstalasi;
use App\MasterUnit;
use App\RiwayatPasien;
use App\MasterTindakan;
use App\LogOralScreening;
use App\Kamar;
use App\PasienPendidikan;
use App\PasienPekerjaan;
use App\Karyawan;
use App\LogBahan;
use App\LogRawatInap;
use App\LogFarmasi;
use App\LogBilling;
use App\LogKlinikIntegrasi;
use App\LogRadiologi;
use App\LogTindakan;
use App\MasterDokterEksternal;
use App\MasterPasienLuar;
use App\MasterRas;
use App\Models\LogType;

use Datatables;
use DB;
use View;
use Auth;

use Carbon\Carbon;
use Spipu\Html2Pdf\Html2Pdf;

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
                            $master_instalasi->where('id', '=', ($request->id == 5) ? 2 : $request->id);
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
        $unitKlinikIntegrasi         = MasterUnit::where('deleted_at', '=', null)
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
            ->first();
        $unitRadiologi        = MasterUnit::where('deleted_at', '=', null)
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
        
        $teknikRadiologiList    = MasterTindakan::where('type', '=', 'Radiologi')->get();
        $pendidikanList         = PasienPendidikan::get();
        $pekerjaanList          = PasienPekerjaan::get();
        $id                     = $request->id;
        $rasList                = MasterRas::get();

        return view('pages.pasien.form_pendaftaran', compact('instalasi', 'unitIgd', 'unitRawatJalan', 'unitRawatInap', 'teknikRadiologiList', 'pendidikanList', 'pekerjaanList', 'id', 'unitKlinikIntegrasi', 'unitRadiologi', 'rasList'));
    }

    // public function showProvinsi(WilayahProvinsi $provinsi){
    //     return view('pages/pasien/form_pendaftaran', compact('provinsi'));
    // }
    // public function tambahWilayah(Request $request){
    //     if(isset($_POST['provinsi'])){
    //         $request -> validate([
    //             'provinsi' => 'required'
    //         ]);
    //         WilayahProvinsi::create([
    //             'nama' => $request->provinsi
    //         ]);
    //         return redirect('/pendaftaran/form/{id}');
    //     }
        // else if(isset($_POST['kota'])){
        //     // $request -> validate([
        //     //     'kota' => 'required'
        //     // ]);
        //     WilayahKota::create([
        //         'nama' => $request->kota
        //     ]);
        //     return redirect('/pendaftaran/form/{id}');
        // }
        // else if(isset($_POST['kecamatan'])){
        //     // $request -> validate([
        //     //     'kecamatan' => 'required'
        //     // ]);
        //     WilayahKecamatan::create([
        //         'nama' => $request->kecamatan
        //     ]);
        //     return redirect('/pendaftaran/form/{id}');
        // }
        // else(isset($_POST['kelurahan'])){
        //     // $request -> validate([
        //     //     'kelurahan' => 'required',
        //     // ]);
        //     WilayahKelurahan::create([
        //         'nama' => $request->kelurahan
        //     ]);
        //     return redirect('/pendaftaran/form/{id}');
        // }

    // }

    public function showFormDetailPasien(Request $request)
    {
        $data['instalasi']    = MasterInstalasi::get();
        $data['unit']         = MasterUnit::where('deleted_at', '=', null)->get();
        $data['pasien']       = Pasien::where('id', '=', $request->id)->first();
        $data['pasien_luar']  = MasterPasienLuar::where('id', '=', $request->id)->first();

        return view('pages.pasien.form_pasien_detail', $data);
    }

    public function dataPendaftaranPasien(Request $request)
    {
        $tanggalAwal = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggalAkhir = date('Y-m-d', strtotime($request->tanggal_akhir));
        $pasienType = $request->pasien_type;

        if ($pasienType != 'all') {
            $dataPendaftaranPasien = LogPendaftaran::whereDate('datetime', '>=', $tanggalAwal)
                ->whereDate('datetime', '<=', $tanggalAkhir)
                ->where('pasien_type', $pasienType)
                ->with(['pasien', 'pasien_luar'])
                ->with('master_instalasi');
        } else {
            $dataPendaftaranPasien = LogPendaftaran::whereDate('datetime', '>=', $tanggalAwal)
                ->whereDate('datetime', '<=', $tanggalAkhir)
                ->with(['pasien', 'pasien_luar'])
                ->with('master_instalasi');
        }

        return Datatables::of($dataPendaftaranPasien)
            ->addColumn(
                'created_at',
                function ($dataPendaftaranPasien) {
                    return Carbon::parse($dataPendaftaranPasien->created_at)->locale('id')->isoFormat('Do MMMM YYYY');
                }
            )
            ->addColumn(
                'namaPasien',
                function ($dataPendaftaranPasien) {
                    if ($dataPendaftaranPasien->pasien_type == 'pasien_luar') {
                        return (isset($dataPendaftaranPasien->pasien_luar->nama)) ? $dataPendaftaranPasien->pasien_luar->nama :  '';
                    } else {
                        return (isset($dataPendaftaranPasien->pasien->nama)) ? $dataPendaftaranPasien->pasien->nama :  '';
                    }
                }
            )
            ->addColumn(
                'instalasi',
                function ($dataPendaftaranPasien) {
                    $getRiwayatPasienList   = $dataPendaftaranPasien->riwayat_pasien;
                    $resultList             = '<b><u>' . $dataPendaftaranPasien->master_instalasi->nama . '</u></b><br>';
                    foreach ($getRiwayatPasienList as $riwayatPasienList) {
                        if ($riwayatPasienList->log_type <> 'Pendaftaran') {
                            if ($riwayatPasienList->log_status == 'Ready') {
                                $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->master_unit->unit . '<br>';
                            } else {
                                $resultList .= '<i class="fas fa-check-square" style="color: #0b690b;"></i> ' . $riwayatPasienList->master_unit->unit . '<br>';
                            }
                        }
                    }
                    return $resultList;
                }
            )
            ->addColumn(
                'action',
                function ($dataPendaftaranPasien) {
                    return  '<a class="btn btn-xs btn-round btn-success btn-trig"
                                    data-id="'              . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? $dataPendaftaranPasien->pasien_luar->id : $dataPendaftaranPasien->pasien->id) . '"
                                    data-iddaftar= "'       . $dataPendaftaranPasien->id . '"
                                    data-nopendaftaran="'   . $dataPendaftaranPasien->nomor_pendaftaran . '"
                                    data-norm="'            . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? 'Pasien Luar' : $dataPendaftaranPasien->pasien->nomor_rm) . '"
                                    data-tglpendaftaran="'  . $dataPendaftaranPasien->created_at . '"
                                    data-tgllhr="'          . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? $dataPendaftaranPasien->pasien_luar->tanggal_lahir : $dataPendaftaranPasien->pasien->tanggal_lahir) . '"
                                    data-nama="'            . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? $dataPendaftaranPasien->pasien_luar->nama : $dataPendaftaranPasien->pasien->nama) . '"
                                    data-kelamin="'         . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? $dataPendaftaranPasien->pasien_luar->kelamin : $dataPendaftaranPasien->pasien->kelamin) . '"
                                    data-nikah="'           . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? '' : $dataPendaftaranPasien->pasien->status_pernikahan) . '"
                                    data-telp="'            . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? $dataPendaftaranPasien->pasien_luar->telepon : $dataPendaftaranPasien->pasien->telp) . '"
                                    data-alamat="'          . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? $dataPendaftaranPasien->pasien_luar->alamat : $dataPendaftaranPasien->pasien->alamat) . '"
                                    data-kelurahan="'       . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? '' : $dataPendaftaranPasien->pasien->kelurahan_nama) . '"
                                    data-kecamatan="'       . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? '' : $dataPendaftaranPasien->pasien->kecamatan_nama) . '"
                                    data-kota="'            . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? '' : $dataPendaftaranPasien->pasien->kota_nama) . '"
                                    data-provinsi="'        . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? '' : $dataPendaftaranPasien->pasien->provinsi_nama) . '"
                                    data-type="'            . $dataPendaftaranPasien->pasien_type . '"
                                    data-instalasi="'       . strtolower($dataPendaftaranPasien->master_instalasi->nama) . '"
                                    >
                    <i class="la flaticon-search-2"></i>
                </a>';
                }
            )
            ->addColumn(
                'nomor_rm',
                function ($dataPendaftaranPasien) {
                    return ($dataPendaftaranPasien->pasien_type == 'pasien_luar') ? 'Pasien Luar' : $dataPendaftaranPasien->pasien->nomor_rm;
                }
            )

            ->addIndexColumn()
            ->rawColumns(['action', 'instalasi'])
            ->make(true);
    }

    public function createPendaftaranPasien(PendaftaranRequest $request, PendaftaranService $pendaftaranService)
    {
        try {
            DB::beginTransaction();
            if ($request->source_data == 'lama') {
                $pendaftaranId = $pendaftaranService->validatePasienFromOldSim($request);
                if (!$pendaftaranId) {
                    $response = array(
                        'status' => false,
                        'message' => 'Pasien sudah terdaftar di SIM Baru',
                        'note' => '',
                    );
                    return response()->json($response);
                }
            } else {
                $pendaftaranService->validateNewPasien($request);
                $pendaftaranId = $pendaftaranService->createPendaftaran($request);
            }
            DB::commit();
            $data = LogPendaftaran::with('pasien')->where('id', $pendaftaranId)->first();
            $response = array(
                'status'        => true,
                'pendaftaranId' => $pendaftaranId,
                'message'       => 'Simpan data sukses.',
                'data'          => $data,
            );
        } catch (\Exception $exception) {
            DB::rollback();
            $response = array(
                'status' => false,
                'message' => 'Simpan data gagal.',
                'note' => 'Pastikan semua kolom terisi dan oral screening terceklist untuk pasien baru',
                'error' => $exception->getMessage()
            );
        }

        return response()->json($response);
    }

    public function createPendaftaranPasienLuar(PendaftaranLuarRequest $request, PendaftaranService $pendaftaranService)
    {
        try {
            DB::beginTransaction();
            if ($request->source_data == 'lama') {
                $pendaftaranId = $pendaftaranService->validatePasienFromOldSim($request);
                if (!$pendaftaranId) {
                    $response = array(
                        'status' => false,
                        'message' => 'Pasien sudah terdaftar di SIM Baru',
                        'note' => '',
                    );
                    return response()->json($response);
                }
            } else {
                $pendaftaranService->validateNewPasienLuar($request);
                $pendaftaranId = $pendaftaranService->createPendaftaran($request);
            }
            DB::commit();
            
            $data = LogPendaftaran::with('pasien_luar')->where('id', $pendaftaranId)->first();
            $response = array(
                'status'        => true,
                'pendaftaranId' => $pendaftaranId,
                'message'       => 'Simpan data sukses.',
                'data'          => $data,
            );
        } catch (\Exception $exception) {
            DB::rollback();
            $response = array(
                'status' => false,
                'message' => 'Simpan data gagal.',
                'note' => '',
                'error' => $exception->getLine() . ' -- ' . $exception->getMessage() // Untuk mengetahui letak kesalan dan pesan, dilihat hanya dari tab network.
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
            ->where('deleted_at', '=', null)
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
        LogKlinikIntegrasiRepository $logKlinikIntegrasiRepository,
        LogOralScreeningRepository $logOralScreeningRepository,
        LogFarmasiRepository $logFarmasiRepository,
        MasterDataService $masterDataService,
        $tipe=null
    ) {
        $logPendaftaran     = LogPendaftaran::where('id', '=', $id)->firstOrFail();
        $logFarmasi         = LogFarmasi::where('log_pendaftaran_id', '=', $id)->where('deleted_at', '=', null)->first();
        $dataSpesialis      = array();
        $dataLog            = array();
        $dataLogId          = array();
        $dataLog[$id]       = 'Pendaftaran';
        $dataLogId[]        = $id;
        $tipe               = !empty($tipe) ? $tipe : null;

        $checkUnitTerpakai  = RiwayatPasien::where('log_pendaftaran_id', '=', $id)->get('unit_id')->pluck('unit_id');
        $unitList           = MasterUnit::where('deleted_at', '=', null)->whereNotIn('id', $checkUnitTerpakai)->where('rujukan', '=', 'Aktif')->get();

        $teknikRadiologiList = MasterTindakan::where('type', '=', 'Radiologi')->get();
        $form               = array();
        $riwayatPasienList  = array();

        foreach ($logPendaftaran->riwayat_pasien as $riwayatPasien) {

            switch ($riwayatPasien->log_type) {

                case LogType::IGD:
                    $dataSpesialis['nama']  = null;
                    $response               = new IgdFormResponse(
                        $logIgdRepository->get($riwayatPasien->log_id),
                        $riwayatPasien
                    );

                    $dataLog[$riwayatPasien->log_id] = $riwayatPasien->log_type;
                    $dataLogId[]            = $riwayatPasien->log_id;
                    $form[]                 = $response->toView();
                    $riwayatPasienList[]    = $riwayatPasien;

                    break;

                case LogType::ORAL_SCREENING:
                    $dataSpesialis['nama']  = null;
                    $response               = new OralScreeningFormResponse(
                        $logOralScreeningRepository->get($riwayatPasien->log_id),
                        $riwayatPasien
                    );
                    $dataLog[$riwayatPasien->log_id] = $riwayatPasien->log_type;
                    $dataLogId[]            = $riwayatPasien->log_id;
                    $form[]                 = $response->toView();
                    $riwayatPasienList[]    = $riwayatPasien;

                    break;

                case LogType::RADIOLOGI:
                    $dataSpesialis['nama']  = null;
                    $radiologiImage         = $logRadiologiRepository->getImage($riwayatPasien->log_id);
                    $log                    = $logRadiologiRepository->get($riwayatPasien->log_id);
                    $response = new RadiologiFormResponse(
                        $log,
                        $riwayatPasien,
                        $radiologiImage
                    );
                    $dataLog[$riwayatPasien->log_id] = $riwayatPasien->log_type;
                    $dataLogId[]            = $riwayatPasien->log_id;
                    $form[]                 = $response->toView();
                    $riwayatPasienList[]    = $riwayatPasien;

                    break;

                case LogType::RAWAT_INAP:
                    $dataSpesialis['nama'] = null;
                    $dataDetail = LogRawatInap::where('id', '=', $riwayatPasien->log_id)->with('dokter:id,name')->first();
                    $riwayatPasien = $riwayatPasien;
                    $dataLog[$riwayatPasien->log_id] = $riwayatPasien->log_type;
                    $dataLogId[] = $riwayatPasien->log_id;
                    $kamarList = Kamar::get();
                    $dokterList = Karyawan::where('tipe', '=', 'Dokter')->get();
                    $karyawanList = Karyawan::where('tipe', '<>', 'Dokter')->get();
                    $tindakanList = MasterTindakan::where('type', '=', 'Rawat Inap')->get();
                    $form[] = View::make('pages.rawat_inap.form_rawat_inap', compact('riwayatPasien', 'dataDetail', 'kamarList', 'dokterList', 'karyawanList', 'tindakanList'));
                    $riwayatPasienList[] = $riwayatPasien;
                    break;

                case LogType::SPESIALIS:
                    $dataSpesialis['nama'] = $riwayatPasien->master_unit->unit;
                    $response = new SpesialisFormResponse(
                        $logSpesialisRepository->get($riwayatPasien->log_id),
                        $riwayatPasien
                    );
                    $dataLog[$riwayatPasien->log_id] = $riwayatPasien->log_type . ' - ' . MasterUnit::where('id', '=', $riwayatPasien->unit_id)->first()->unit;
                    $dataLogId[] = $riwayatPasien->log_id;
                    $form[] = $response->toView();
                    $riwayatPasienList[] = $riwayatPasien;
                    break;

                case LogType::KLINIK_INTEGRASI:
                    $dataSpesialis['nama'] = $riwayatPasien->master_unit->unit;
                    $response = new KlinikIntegrasiFormResponse(
                        $logKlinikIntegrasiRepository->get($riwayatPasien->log_id),
                        $riwayatPasien
                    );
                    $dataLog[$riwayatPasien->log_id] = $riwayatPasien->log_type . ' - ' . MasterUnit::where('id', '=', $riwayatPasien->unit_id)->first()->unit;
                    $dataLogId[] = $riwayatPasien->log_id;
                    $form[] = $response->toView();
                    $riwayatPasienList[] = $riwayatPasien;
                    break;

                case LogType::FARMASI:
                    $dataObat               = $logFarmasiRepository->getDataObat($logFarmasi->id);
                    $form[]                 = View::make('pages.farmasi.form_farmasi', compact('riwayatPasien', 'logFarmasi', 'dataSpesialis', 'dataObat'));
                    $riwayatPasienList[]    = $riwayatPasien;
                    break;

                case LogType::BILLING:
                    $riwayatBilling         = LogTindakan::whereIn('log_id', $dataLogId)->where('deleted_at', '=', null)->where('log_pendaftaran_id', $id)->where('pasien_id', '=', $riwayatPasien->pasien_id)->get();
                    $riwayatBillingLogId    = LogTindakan::select('log_id')->whereIn('log_id', $dataLogId)->where('deleted_at', '=', null)->where('log_pendaftaran_id', $id)->where('pasien_id', '=', $riwayatPasien->pasien_id)->pluck('log_id')->toArray();
                    $riwayatFarmasi         = (!empty($logFarmasi)) ? $logFarmasiRepository->getDataObat($logFarmasi->id) : $logFarmasiRepository->getDataObat(0);
                    $logBilling             = LogBilling::where('log_pendaftaran_id', '=', $id)->with('logPendaftaran')->with('pasien')->first();
                    $dokterId               = ($logBilling->logPendaftaran->referensi_id != '' || $logBilling->logPendaftaran->referensi_id != null) ? LogPendaftaran::where('id', '=', $id)->with('logTindakanOne.dokterOne')->first() : false;
                    if ($logBilling->logPendaftaran->instalasi_id==4) {
                        $information       = json_decode($logBilling->logPendaftaran->information);
                        if (!empty($information->mahasiswa_id)) {
                            $mahasiswa          = Users::where('id', '=', $information->mahasiswa_id)->first();
                        } else {
                            $mahasiswa      = null;
                        }
                    } else {
                        $mahasiswa          = (isset($dokterId->logTindakanOne->dokterOne)) ? Users::where('id', '=', $dokterId->logTindakanOne->dokterOne->karyawan_id)->first() : null;
                    }
                    $idDokterInterpretasi = null;
                    foreach ($riwayatPasienList as $listRiwayat) {
                        if ($listRiwayat->log_type == "Radiologi") {
                            $logRadiologi = $logRadiologiRepository->get($listRiwayat->log_id);
                            $information  = json_decode($logRadiologi->information);
                            try {
                                $idDokterInterpretasi = $information->dokter_interpretasi;
                            } catch (\Exception $e) {
                                $idDokterInterpretasi = null;
                            }
                        }
                    }
                    $logBahan               = ($mahasiswa != null) ? LogBahan::where('dokter_id', '=', $mahasiswa->id)->whereIn('log_id', $dataLogId)->get() : null;
                    $klinikIntegrasiId      = LogKlinikIntegrasi::where('log_pendaftaran_id', $id)->where('deleted_at', null)->first();
                    $bahanList              = ($klinikIntegrasiId != null) ? LogBahan::where('log_id', $klinikIntegrasiId->id)->where('deleted_at', null)->get() : null;
                    $form[]                 = View::make('pages.billing.form_billing', compact('dokterId', 'mahasiswa', 'idDokterInterpretasi', 'riwayatPasien', 'riwayatBilling', 'dataLog', 'riwayatBillingLogId', 'id', 'logBilling', 'riwayatFarmasi', 'logBahan', 'bahanList'));
                    $riwayatPasienList[]    = $riwayatPasien;

                default:
                    // Nothing
            }
        }

        return view('pages.pasien.form_kunjungan_pasien', compact('form', 'riwayatPasienList', 'unitList', 'logPendaftaran', 'teknikRadiologiList', 'logFarmasi', 'logBilling', 'tipe'));
    }

    public function pdfFormulir(Request $request, $id, $temp = null)
    {
        if ($temp != null) {
            $data['data']       = LogPendaftaranTemp::where('id', '=', $request->id)->with('pasienTemp.pasien_pekerjaan')->first();
            $template           = 'pasien.pdf_formulir_pendaftaran_pasien_temp';
        } else {
            $data['data']       = LogPendaftaran::where('id', '=', $request->id)->first();
            $template           = 'pasien.pdf_formulir_pendaftaran_pasien';
        }

        $data['dataDetail'] = json_decode($data['data']->information);
        $data['data']->printedBy        = Auth::user()->name;
        $data['data']->printDate        = date('d/m/Y H:i:s', strtotime(now()));
        $content        = view('pages.' . $template, $data)->render();
        $html2pdf       = new Html2Pdf('P', 'A4', 'en');
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }

    public function tarifPendaftaranIndex()
    {
        $tarifPendaftaran = MasterTindakan::where('status', 'fixed')->get();
        return view('pages.pengaturan.tarif_pendaftaran', compact('tarifPendaftaran'));
    }

    public function tarifPendaftaranUpdate(Request $request)
    {
        for ($i = 0; $i < count($request->id); $i++) {
            $updateTarifTindakan = MasterTindakan::where('id', $request->id[$i])
                ->update(
                    [
                        'harga' => CustomHelpers::parseNumber($request->tarifPasien[$i])
                    ]
                );
        }

        if ($updateTarifTindakan) {
            $response   = array(
                'status'    => true,
                'message'   => 'Update data sukses.'
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Update data gagal.'
            );
        }
        return response()->json($response);
    }

    public function halamanLaporanKunjungan()
    {
        return view('pages.pendaftaran.report_kunjungan');
    }

    public function dataLaporanKunjungan(Request $request, LogPendaftaranRepository $logPendaftaranRepository)
    {
        $data = $logPendaftaranRepository->getInRangeWithStatus($request->tanggal_awal, $request->tanggal_akhir, $request->filter_pasien, $request->status_finalisasi);
        return Datatables::of($data)
            ->addColumn(
                'instalasi',
                function ($dataPendaftaranPasien) {
                    $getRiwayatPasienList   = $dataPendaftaranPasien->riwayat_pasien;
                    $resultList             = '<b><u>' . $dataPendaftaranPasien->master_instalasi->nama . '</u></b><br>';
                    foreach ($getRiwayatPasienList as $riwayatPasienList) {
                        if ($riwayatPasienList->log_type <> 'Pendaftaran') {
                            if ($riwayatPasienList->log_status == 'Ready') {
                                $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->master_unit->unit . '<br>';
                            } else {
                                $resultList .= '<i class="fas fa-check-square" style="color: #0b690b;"></i> ' . $riwayatPasienList->master_unit->unit . '<br>';
                            }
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

            ->addIndexColumn()
            ->rawColumns(['instalasi', 'action'])
            ->make(true);
    }

    public function validasiKtpLuar(Request $request)
    {
        $checkValidasiKtp = MasterPasienLuar::where('ktp', '=', $request->id)->first();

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

    public function pdfFormulirRadiologi($id)
    {
        $data['data']          = LogPendaftaran::where('id', '=', $id)->first();
        $data['listRadiologi'] = MasterTindakan::where('type', '=', 'Radiologi')->get();
        $data['detail']        = LogRadiologi::where('log_pendaftaran_id', $id)->first();
        $template              = 'pasien.pdf_formulir_pendaftaran_radiologi';

        if ($data['data']->dokter_eksternal_id != null) {
            $data['dokter']    = MasterDokterEksternal::where('id', $data['data']->dokter_eksternal_id)->first();
        } else {
            $data['dokter']    = null;
        }

        $data['dataDetail'] = json_decode($data['data']->information);
        $data['data']->printedBy        = Auth::user()->name;
        $data['data']->printDate        = date('d/m/Y H:i:s', strtotime(now()));
        $content        = view('pages.' . $template, $data)->render();
        $html2pdf       = new Html2Pdf('P', 'F4', 'en');
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }
}
