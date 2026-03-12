<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\LogPendaftaran;
use App\LogRekamMedis;
use App\LogTindakan;
use App\LogTindakanDental;
use App\MasterUnit;
use App\Models\LogType;
use App\Services\BillingService;
use App\Services\PendaftaranService;
use App\Services\OdontogramService;
use App\Services\ResepService;

use App\Repositories\LogLabDentalRepository;
use App\Repositories\LogTindakanRepository;
use App\Repositories\RiwayatPasienRepository;
use App\Repositories\RujukanRepository;
use App\Services\SatuSehatService;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use SebastianBergmann\CodeCoverage\Report\Xml\Unit;

class LogRekamMedisController extends Controller
{
    protected $logSpesialisRepository;
    protected $logTindakanRepository;
    protected $notificationService;
    protected $odontogramService;
    protected $icdRepository;
    protected $logKontrolService;
    protected $resepService;
    protected $satuSehatService;
    protected $riwayatPasienRepository;
    protected $rujukanRepository;

    public function __construct(
        ResepService $resepService,
        SatuSehatService $satuSehatService,
        RiwayatPasienRepository $riwayatPasienRepository,
        RujukanRepository $rujukanRepository
    )
    {
        $this->resepService = $resepService;
        $this->satuSehatService = $satuSehatService;
        $this->riwayatPasienRepository = $riwayatPasienRepository;
        $this->rujukanRepository = $rujukanRepository;
    }

    public function index(string $id)
    {
        $logPendaftaran = LogPendaftaran::where('id', '=', $id)->firstOrFail();
        return view('pages.rekamMedisDetail', compact('logPendaftaran'));
    }

    public function getFormOrder(Request $request)
    {
        $masterForm         = file_get_contents(base_path("etc/forms/" . $request->master_form . ".json"));
        $dataOrder          = json_decode($masterForm, true);
        $data['formOrder']  =$dataOrder['1. Form Order']['content'];
        return view('pages.formOrder', $data);
    }

    public function store(Request $request, BillingService $billingService)
    {
        DB::beginTransaction();
        try {
            $fulldate       = date('Y-m-d H:i:s');
            $idPasien       = !empty($request->pasien_id) ? $request->pasien_id : config('app.pasien_blank_id');
            $information    = array_filter($request->all());
            $result         = array();
            unset($information['_token']);
            unset($information['_method']);

            // TODO: Harusnya cukup 1 yaitu di LogPendaftaranRepository saja
            $logPendaftaranCreated = LogPendaftaran::create(
                [
                    'nomor_pendaftaran'     => $this->createNomorPendaftaran(),
                    'pasien_type'           => $request->pasien_type,
                    'pasien_id'             => $idPasien,
                    'nomor_rm'              => $request->nomor_rm,
                    'datetime'              => $fulldate,
                    'user_id'               => Auth::user()->id,
                    'instalasi_id'          => $request->instalasi_id,
                    'unit_id'               => $request->unit_id,
                    'information'           => '',
                    'dokter_eksternal_id'   => $request->dokter_eksternal_id,
                    'faskes_eksternal_id'   => $request->faskes_eksternal_id
                ]
            );
            $pendaftaranId = $logPendaftaranCreated->id;
            $result[]   = array(
                'pendaftaran' => $logPendaftaranCreated
            );

            // Create data rekam medis baru
            $logRekamMedisCreated = LogRekamMedis::create(
                [
                    'log_pendaftaran_id'=> $pendaftaranId,
                    'tipe'              => 'Lab Dental',
                    'master_form'       => $request->master_form,
                    'tanggal_mulai'     => $fulldate,
                    'tanggal_selesai'   => null,
                    'instalasi_id'      => $request->instalasi_id,
                    'unit_id'           => $request->unit_id,
                    'kamar_id'          => null,
                    'dokter_id'         => null,
                    'pasien_id'         => $idPasien,
                    'keluhan_utama'     => '',
                    'information'       => json_encode($information),
                    'total'             => 0,
                    'status'            => 'Ready',
                    'user_id'           => Auth::user()->id,
                    'sort'              => 0,
                    'referensi_id'      => null,
                    'pasien'            => isset($request->nama) ? $request->nama : null,
                    'telepon'           => isset($request->telp) ? $request->telp : null,
                    'handphone'         => isset($request->handphone) ? $request->handphone : null,
                    'estimasi'          => isset($request->estimasi) ? $request->estimasi : null,
                    'tanggal_estimasi'  => date('Y-m-d H:i:s', strtotime($request->tanggal_selesai)),
                    'created_by'        => Auth::user()->name,
                    'updated_by'        => Auth::user()->name
                ]
            );

            $result[]   = array(
                'rekamMedis' => $logRekamMedisCreated
            );

            $billing = $billingService->createLogBilling($pendaftaranId, PendaftaranService::BILLING, $idPasien, $request->pasien_type);

            $result[]   = array(
                'billing' => $billing
            );

            DB::commit();
            $response = array(
                'status'        => true,
                'pendaftaranId' => $pendaftaranId,
                'message'       => 'Simpan data sukses.',
                'data'          => $result,
            );
        } catch (\Exception $exception) {
            DB::rollback();
            $response = array(
                'status' => false,
                'message' => 'Simpan data gagal.',
                'error' => $exception->getMessage()
            );
        }

        return response()->json($response);
    }

    public function show(int $id)
    {
        $data['logRekamMedis']  = LogRekamMedis::where('id', '=', $id)->firstOrFail();
        $masterForm             = file_get_contents(base_path("etc/forms/" . $data['logRekamMedis']->master_form . ".json"));
        $data['formRekamMedis'] = json_decode($masterForm, true);
        $data['information']    = json_decode($data['logRekamMedis']->information, true);
        $data['riwayatPasien']  = $data['logRekamMedis'];
        $data['finalisasi']     = $data['logRekamMedis'];
        return view('pages.formRekamMedis', $data);
    }

    public function update(
        Request $request,
        LogTindakanRepository $logTindakanRepository,
        OdontogramService $odontogramService,
        LogLabDentalRepository $logLabDentalRepository
    )
    {
        // Note : UnitID (6) adalah Lab. Dental dimana tidak ada DokterID
        if ((!isset($request->dokter_id) || $request->dokter_id == null) && $request->unit_id != 6) {
            $response = [
                'status'    => false,
                'message'   => 'Data Dokter tidak boleh kosong.',
                'note'      => ''
            ];
        } else {
            $finalResult = array();

            $information = array_filter($request->all());
            $log_pendaftaran_id = $request->log_pendaftaran_id;
            unset($information['_token']);
            unset($information['_method']);
            DB::beginTransaction();
            try {
                foreach ($information as $key => $value) {
                    if (is_object($information[$key])) {
                        $file = $request->file($key);
                        $keyname = substr($key, 0, strlen($key)-5);
                        $filename = $file->getClientOriginalName();
                        $file->move(base_path('/public/images/RekamMedisImages'), $filename);
                        unset($information[$key]);
                        unset($information[$keyname]);
                        $addNew = array($keyname => $filename);
                        $information = array_merge($information, $addNew);
                    }
                }

                $updateResult = LogRekamMedis::where('id', $request->rekam_medis_id)
                    ->update(
                        [
                            'dokter_id'     => $request->dokter_id,
                            'kamar_id'     => isset($request->kamar_id) ? $request->kamar_id : null,
                            'keluhan_utama' => $request->keluhan_utama,
                            'information'   => json_encode($information),
                            'updated_by'    => Auth::user()->name
                        ]
                    );

                if ($updateResult) {
                    $finalResult['updateData'] = array(
                        'rekamMedisId' => $request->rekam_medis_id,
                        'updateData'   => $updateResult
                    );
                } else {
                    $finalResult['updateData'] = array(
                        'rekamMedisId' => $request->rekam_medis_id,
                        'updateData'   => 'Tidak ada data yang diubah'
                    );
                }

                if (isset($request->finalize)) {
                    if ($request->finalize==1) {
                        $status = 'Done';
                    } else {
                        $status = 'Ready';
                    }
                    LogRekamMedis::where('id', $request->rekam_medis_id)
                    ->update(
                        [
                            'status'    => $status,
                            'updated_by'=> Auth::user()->name
                        ]
                    );

                    if($request->unit_id == 6) {
                        $isIndikatorChecked = $logLabDentalRepository->getIndikatorMutuChecklist((object) ['information' => json_encode($information)]);
                        $information['custom_check_indikator_mutu'] = false;
                        $information['custom_check_indikator_mutu_value'] = $isIndikatorChecked ? "on" : "off";
                        $updateIndikatorMutu = LogRekamMedis::where('id', $request->rekam_medis_id)
                            ->update(
                                [
                                    'tanggal_selesai'   => date('Y-m-d H:i:s'),
                                    'information'       => json_encode($information),
                                    'updated_by'        => Auth::user()->name
                            ]
                        );

                        if ($updateIndikatorMutu) {
                            $finalResult['inikatorMutu'] = array(
                                'rekamMedisId' => $request->rekam_medis_id,
                                'updateIndikatorMutu'   => $updateIndikatorMutu
                            );
                        } else {
                            $finalResult['inikatorMutu'] = array(
                                'rekamMedisId' => $request->rekam_medis_id,
                                'updateIndikatorMutu'   => 'Tidak ada data yang diubah'
                            );
                        }
                    }
                }

                // Simpan Tindakan
                if (isset($request->tindakan_id) || isset($request->nama_tindakan) ) {
                    if (!isset($request->nama_tindakan)) { //Nama tindakan hanya ada di unit Lab Dental dengan custom tindakan
                        if ((empty($request->tenaga_medis_id) || empty($request->sebagai)) && $request->unit_id != 6) {
                            $response   = array(
                                'status'        => false,
                                'message'       => 'Mohon, masukan nama atau status tenaga medis',
                            );
                            return response()->json($response);
                        }

                        $createTindakan = $logTindakanRepository->simpanTindakan($request, 'Rekam Medis', 'log_rekam_medis', $request->rekam_medis_id);

                    } else {
                        if (isset($request->tindakan_id)) {
                            $createTindakan = $logTindakanRepository->simpanTindakanDental($request, 'Rekam Medis', 'log_rekam_medis', $request->rekam_medis_id);
                        } else {
                            $biaya_tindakan = 0;
                            $jumlah_tindakan = 0;

                            foreach ($request->biaya_tindakan as $biaya) {
                                $biaya_tindakan += $biaya;
                            }

                            foreach ($request->jumlah as $jml_tindakan) {
                                $jumlah_tindakan += $jml_tindakan;
                            }

                            $LogTindakanId = LogTindakan::create(
                                [
                                    'log_type'          => 'Rekam Medis',
                                    'log_table'         => 'log_rekam_medis',
                                    'log_pendaftaran_id'=> $request->log_pendaftaran_id,
                                    'log_id'            => $request->rekam_medis_id,
                                    'pasien_id'         => $request->pasien_id,
                                    'tindakan_id'       => $request->tindakan_id,
                                    'tarif_jenis_id'    => 6,
                                    'keterangan'        => $request->keterangan_tindakan,
                                    'nama_tindakan'     => $request->nama_tindakan,
                                    'nama_tarif_jenis'  => 'Tarif Dental',
                                    'tarif'             => $biaya_tindakan,
                                    'tarif_pembulatan'  => $biaya_tindakan,
                                    'jumlah'            => $jumlah_tindakan,
                                    'total_tarif'       => $biaya_tindakan,
                                    'user_id'           => Auth::user()->id
                                ]
                            )->id;

                            foreach ($request->tindakan as $key => $nama_tindakan) {
                                $LogTindakanDental = LogTindakanDental::create(
                                    [
                                        'log_tindakan_id'   => $LogTindakanId,
                                        'nama_tindakan'     => $nama_tindakan,
                                        'jumlah'            => $request->jumlah[$key],
                                        'tarif'             => $request->biaya_tindakan[$key],
                                        'tarif_pembulatan'  => $request->biaya_tindakan[$key],
                                        'total_tarif'       => $request->biaya_tindakan[$key]
                                    ]
                                );
                            }

                            // simpan data total cost
                            $total_cost = LogTindakan::where('log_type', '=', 'Rekam Medis')->where('log_id', '=', $request->rekam_medis_id)->sum('total_tarif');
                            LogRekamMedis::where('id', '=', $request->rekam_medis_id)
                            ->update(
                                [
                                    'total'     => $total_cost,
                                    'updated_by'=> Auth::user()->name
                                ]
                            );
                        }
                    }
                } else {
                    $finalResult['tindakan'] = array(
                        'status' => false,
                        'message' => 'Tidak ada tindakan yang disimpan'
                    );
                }

                // $resultOdontogram = $odontogramService->save($request, 'Rekam Medis', 'log_rekam_medis', $request->rekam_medis_id);
                $resultOdontogram = $odontogramService->saveV2($request, 'Rekam Medis', 'log_rekam_medis', $request->rekam_medis_id);
                $finalResult['odontogram'] = $resultOdontogram;

                // Simpan data Resep Obat, unit_id=6 adalah LabDental tidak ada resep
                if ($request->unit_id != 6) {
                    // Simpan data Resep Obat
                    $this->resepService->createLogResep($log_pendaftaran_id, 'Rekam Medis', 'log_rekam_medis', $request->rekam_medis_id, $request);
                }

                // create composition
                $compositionResult = $this->satuSehatService->createComposition($log_pendaftaran_id);
                $finalResult['composition'] = $compositionResult;
                // create observation
                $observationResult = $this->satuSehatService->createObservation($log_pendaftaran_id);
                $finalResult['observation'] = $observationResult;
                // // create procedure
                $procedureResult = $this->satuSehatService->createProcedure($request);
                $finalResult['procedure'] = $procedureResult;

                DB::commit();
                $response = array(
                    'status' => true,
                    'message' => 'Update data sukses.',
                    'note' => '',
                    'data' => $finalResult
                );
            } catch (\Exception $e) {
                DB::rollback();
                $response = array(
                    'status' => false,
                    'message' => 'Update data gagal.',
                    'note' => $e->getMessage(),
                    'data' => $finalResult
                );
            }
        }
        return response()->json($response);
    }

    public function destroy($id)
    {
        // Hapus data rekam medis
    }

    public function storeRujukan(Request $request)
    {
        DB::beginTransaction();
        try {
            $fulldate       = date('Y-m-d H:i:s');
            $idPasien       = !empty($request->pasien_id) ? $request->pasien_id : config('app.pasien_blank_id');
            $information    = array_filter($request->all());
            $result         = array();
            unset($information['_token']);
            unset($information['_method']);

            // Cari MasterUnit Tujuan
            $unit           = MasterUnit::where('id', $request->rujukan_unit_id)->first();

            // Create data rekam medis baru
            // Create LogRekamMedis (IBS)
            $logRekamMedisCreated = LogRekamMedis::create(
                [
                    'log_pendaftaran_id'=> $request->log_pendaftaran_id,
                    'tipe'              => $unit->unit,
                    'master_form'       => $unit->master_form,
                    'tanggal_mulai'     => $fulldate,
                    'tanggal_selesai'   => null,
                    'instalasi_id'      => $request->instalasi_id,
                    'unit_id'           => $unit->id,
                    'kamar_id'          => null,
                    'dokter_id'         => null,
                    'pasien_id'         => $idPasien,
                    'keluhan_utama'     => '',
                    'information'       => json_encode($information),
                    'total'             => 0,
                    'status'            => 'Ready',
                    'user_id'           => Auth::user()->id,
                    'sort'              => 0,
                    'referensi_id'      => null,
                    'pasien'            => isset($request->nama) ? $request->nama : null,
                    'telepon'           => isset($request->telp) ? $request->telp : null,
                    'handphone'         => isset($request->handphone) ? $request->handphone : '',
                    'estimasi'          => isset($request->estimasi) ? $request->estimasi : 0,
                    'tanggal_estimasi'  => date('Y-m-d H:i:s', strtotime($request->tanggal_selesai)),
                    'created_by'        => Auth::user()->name,
                    'updated_by'        => Auth::user()->name
                ]
            );

            // Create RiwayatPasien
            $riwayatPasienCreated = $this->riwayatPasienRepository->create(
                $request->log_pendaftaran_id,
                $unit->id,
                $idPasien,
                '',
                $unit->log_type,
                $unit->log_table,
                $logRekamMedisCreated->id,
                ''
            );

            // Create Rujukan
            if (isset($riwayatPasienCreated)) {
                $rujukanCrated = $this->rujukanRepository->create(
                    $request->log_rekam_medis_id,
                    $riwayatPasienCreated->id,
                    Auth::user()->id,
                    isset($request->description) ? $request->description : '',
                );
            }
            $result[]   = array(
                'rekamMedis' => $logRekamMedisCreated,
                'riwayatPasien' => $riwayatPasienCreated,
                'rujukan' => isset($rujukanCrated) ? $rujukanCrated : null,
            );


            DB::commit();
            $response = array(
                'status'        => true,
                'pendaftaranId' => $request->log_pendaftaran_id,
                'message'       => 'Simpan data sukses.',
                'data'          => $result,
            );
        } catch (\Exception $exception) {
            DB::rollback();
            $response = array(
                'status' => false,
                'message' => 'Simpan data gagal.',
                'error' => $exception->getMessage()
            );
        }

        return response()->json($response);
    }

    public function detailRekamMedis(string $id)
    {
        $data['logRekamMedis']  = LogRekamMedis::where('id', '=', $id)->firstOrFail();
        $masterForm             = file_get_contents(base_path("etc/forms/" . $data['logRekamMedis']->master_form . ".json"));
        $data['formRekamMedis'] = json_decode($masterForm, true);
        $data['information']    = json_decode($data['logRekamMedis']->information, true);
        $data['riwayatPasien']  = $data['logRekamMedis'];
        $data['finalisasi']     = $data['logRekamMedis'];
        return view('pages.formRekamMedis', $data);
    }

    public function kunjungan(Request $request)
    {
        return view('pages.dataKunjunganPasien');
    }

    public function kunjunganData(Request $request)
    {
        $tanggalAwal    = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggalAkhir   = date('Y-m-d', strtotime($request->tanggal_akhir));
        $pasienType     = $request->pasien_type;
        $dataPendaftaranPasien = LogPendaftaran::where(
            function ($query) use ($pasienType) {
                if ($pasienType != 'all') {
                    $query->where('pasien_type', $pasienType);
                }
            }
        )
            ->where(DB::raw('LEFT(datetime,10)'), '>=', $tanggalAwal )
            ->where(DB::raw('LEFT(datetime,10)'), '<=', $tanggalAkhir )
            ->with('pasien:id,pasien_type,nomor_rm,nama')
            ->with('master_instalasi:id,nama');

        return Datatables::of($dataPendaftaranPasien)
            ->addColumn(
                'tanggal_masuk',
                function ($dataPendaftaranPasien) {
                    return Carbon::parse($dataPendaftaranPasien->datetime)->locale('id')->isoFormat('Do MMMM YYYY');
                }
            )
            ->addColumn(
                'instalasi',
                function ($dataPendaftaranPasien) {
                    $resultList             = '<b><u>' . ($dataPendaftaranPasien->master_instalasi != null ? $dataPendaftaranPasien->master_instalasi->nama : "~") . '</u></b><br>';
                    foreach ($dataPendaftaranPasien->logRekamMedis as $riwayatPasienList) {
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
                    return  '<a class="btn btn-xs btn-round btn-success btn-trig" data-iddaftar= "' . $dataPendaftaranPasien->id . '">
                                <i class="la flaticon-search-2"></i>
                            </a>
                            <a class="btn btn-xs btn-round btn-info" href= "' . url('/logRekamMedis/' . $dataPendaftaranPasien->id ) . '" target="_blank">
                                <i class="fas fa-paper-plane"></i>
                            </a>';
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action', 'instalasi'])
            ->make(true);
    }

    protected function createNomorPendaftaran()
    {
        $defaultFormat = date('ymd-');
        $getLastNomorPendaftaran = DB::table('log_pendaftaran')->select(DB::raw('IFNULL(MAX(nomor_pendaftaran),0) as id_max'))
            ->where('nomor_pendaftaran', 'like', '%'.$defaultFormat.'%')
            ->first();
        $resultNewNomorPendaftaran = $defaultFormat.str_pad(((int) (substr($getLastNomorPendaftaran->id_max, -4)) + 1), 4, '0', STR_PAD_LEFT);

        return $resultNewNomorPendaftaran;
    }

    public function kunjunganPerUnit(String $id_unit)
    {
        $data['unit'] = MasterUnit::where('id', $id_unit)->first();
        return view('pages.dataKunjunganPerUnit', $data);
    }

    public function kunjunganDataPerUnit(Request $request)
    {
        $data = $this->getDataReport($request);
        return Datatables::of($data)
            ->addColumn(
                'tanggal_masuk',
                function ($data) {
                    return Carbon::parse($data->tanggal_mulai)->locale('id')->isoFormat('Do MMMM YYYY');
                }
            )
            ->addColumn(
                'tanggal_selesai',
                function ($data) {
                    if (isset($data->tanggal_selesai)) {
                        return Carbon::parse($data->tanggal_selesai)->locale('id')->isoFormat('Do MMMM YYYY');
                    }
                }
            )
            ->addColumn(
                'indikator_mutu',
                function ($data) {
                    $dentalRepo = new LogLabDentalRepository();
                    $indikator_mutu = $dentalRepo->getIndikatorMutu($data);
                    return $indikator_mutu;
                }
            )
            ->addColumn(
                'indikator_mutu_checklist',
                function ($data) {
                    $dentalRepo = new LogLabDentalRepository();
                    $isIndikatorChecked = $dentalRepo->getIndikatorMutuChecklist($data);
                    return '<div class="form-group form-check">
                        <label class="mb-0 text-center">
                        <input id="indikator_mutu_check_'. $data->id .'" onChange="updateIndikatorMutuChecklist('. $data->id .')" type="checkbox" class="form-check-input" '. ($isIndikatorChecked ? 'checked="checked"' : '') .'>
                        <span class="form-check-sign"></span>
                        </label>
                    </div>';
                }
            )
            ->addColumn(
                'masuk',
                function ($data) {
                    $dentalRepo = new LogLabDentalRepository();
                    return $dentalRepo->getMasuk($data);
                }
            )
            ->addColumn(
                'jadi',
                function ($data) {
                    $dentalRepo = new LogLabDentalRepository();
                    return $dentalRepo->getJadi($data);
                }
            )
            ->addColumn(
                'vita',
                function ($data) {
                    $dentalRepo = new LogLabDentalRepository();
                    return $dentalRepo->getVita($data);
                }
            )
            ->addColumn(
                'prosesing',
                function ($data) {
                    $dentalRepo = new LogLabDentalRepository();
                    return $dentalRepo->getProsesing($data);
                }
            )
            ->addColumn(
                'keterangan',
                function ($data) {
                    $dentalRepo = new LogLabDentalRepository();
                    return $dentalRepo->getKeterangan($data);
                }
            )
            ->addColumn(
                'elemen_gigi',
                function ($data) {
                    $dentalRepo = new LogLabDentalRepository();
                    return $dentalRepo->getElemenGigi($data);
                }
            )
            ->addColumn(
                'harga',
                function ($data) {
                    $dentalRepo = new LogLabDentalRepository();
                    return $dentalRepo->getHarga($data);
                }
            )
            ->addColumn(
                'action',
                function ($data) {
                    return  '<a class="btn btn-xs btn-round btn-success" href= "' . url('/logRekamMedis/unit/detail/' . $data->id ) . '" target="_blank">
                                <i class="la flaticon-search-2"></i>
                            </a>';
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action', 'indikator_mutu_checklist'])
            ->make(true);
    }

    public function reportDataPerUnit(Request $request)
    {
        $data = $this->getDataReport($request);
        return Datatables::of($data)
            ->addColumn(
                'tanggal_masuk',
                function ($data) {
                    return Carbon::parse($data->tanggal_mulai)->locale('id')->isoFormat('Do MMMM YYYY');
                }
            )
            ->addColumn(
                'action',
                function ($data) {
                    return  '<a class="btn btn-xs btn-round btn-success" href= "' . url('/logRekamMedis/unit/detail/' . $data->id ) . '" target="_blank">
                                <i class="la flaticon-search-2"></i>
                            </a>';
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action'])
            ->make(true);
    }

    public function exportToExcel(Request $request, $id_unit = null)
    {
        $request->request->add(['id_unit' => $id_unit]);
        $dentalRepo = new LogLabDentalRepository();
        $data       = $this->getDataReport($request);
        $template   = 'template_laporan_lab_dental.xlsx';
        $filename   = 'Laporan_Lab_Dental_' . date('YmdHis') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/' . $template));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A10', 'Laporan Lab Dental');
        $sheet->setCellValue('C12', Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));

        $number = 1;
        foreach ($data as $content) {
            $row = 15 + $number;
            $sheet->setCellValue('A' . $row, $number);
            $sheet->setCellValue('B' . $row, $content->dokter_perujuk);
            $sheet->setCellValue('C' . $row, $content->nama_pasien);
            $sheet->setCellValue('D' . $row, $dentalRepo->getProsesing($content));
            $sheet->setCellValue('E' . $row, $dentalRepo->getKeterangan($content));
            $sheet->setCellValue('F' . $row, $dentalRepo->getVita($content));
            $sheet->setCellValue('G' . $row, $dentalRepo->getElemenGigi($content));
            $sheet->setCellValue('H' . $row, $content->no_rm);
            $sheet->setCellValue('I' . $row, $dentalRepo->getMasuk($content));
            $sheet->setCellValue('J' . $row, $dentalRepo->getJadi($content));
            $sheet->setCellValue('K' . $row, ($dentalRepo->getIndikatorMutuChecklist($content) ? '✓' : ''));
            $sheet->setCellValue('L' . $row, $content->total_lab_cost);
            $sheet->setCellValue('M' . $row, $content->total_biaya_tambahan);
            $sheet->setCellValue('N' . $row, $content->total_biaya_lab_dental);
            $number++;
        }

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ],
            ],
        ];
        $sheet->getStyle('A15:N' . (($number - 1) + 15))->applyFromArray($styleArray);

        if (ob_get_contents()) ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function printExcel(Request $request, $id_unit = null)
    {
        // dd($request->all());
        $unit = MasterUnit::where('id', $request->unit_id)->first();
        switch ($unit->log_type) {
            case LogType::IBS :
                $unit_id = $unit->id;
                $tanggal_awal = date('Y-m-d', strtotime($request->tanggal_awal));
                $tanggal_akhir = date('Y-m-d', strtotime($request->tanggal_akhir));
                $queryString = "SELECT
                                    lp.id, lp.nomor_pendaftaran, lp.`datetime`, JSON_UNQUOTE(lrm.information->'$.lp_jam_mulai') AS jam_rencana_operasi,
                                    JSON_UNQUOTE(lrm.information->'$.lp_ruang_tindakan') AS ruang_operasi,
                                    p.nomor_rm, p.nama, TIMESTAMPDIFF(YEAR, p.tanggal_lahir, lrm.created_at) AS umur, p.kelamin,
                                    lp.tipe, li10.kode_icd10, li10.nama_icd10, li9.kode_icd9, li9.nama_icd9,
                                    u1.`name` AS dokter_bedah, u2.`name` AS dokter_anestesi, u3.`name` AS asisten_1, u4.`name` AS asisten_2,
                                    u5.`name` AS perawat_scrub, u6.`name` AS penata_anestesi, u7.`name` AS circular
                                FROM log_rekam_medis lrm
                                    INNER JOIN log_pendaftaran lp ON lp.id = lrm.log_pendaftaran_id
                                    INNER JOIN pasien p ON p.id = lrm.pasien_id
                                    LEFT JOIN users u1 ON CAST(lrm.information->'$.dokter_id' AS UNSIGNED) = u1.id
                                    LEFT JOIN users u2 ON CAST(lrm.information->'$.lp_dokter_anestesi' AS UNSIGNED) = u2.id
                                    LEFT JOIN users u3 ON CAST(lrm.information->'$.lp_asisten_operator_1' AS UNSIGNED) = u3.id
                                    LEFT JOIN users u4 ON CAST(lrm.information->'$.lp_asisten_operator_2' AS UNSIGNED) = u4.id
                                    LEFT JOIN users u5 ON CAST(lrm.information->'$.lp_perawat_scrub' AS UNSIGNED) = u5.id
                                    LEFT JOIN users u6 ON CAST(lrm.information->'$.lp_penata_anestesi' AS UNSIGNED) = u6.id
                                    LEFT JOIN users u7 ON CAST(lrm.information->'$.lp_sirculer' AS UNSIGNED) = u7.id
                                    LEFT JOIN log_icd10 li10 ON li10.log_pendaftaran_id = lrm.log_pendaftaran_id
                                    LEFT JOIN log_icd9 li9 ON li9.log_pendaftaran_id= lrm.log_pendaftaran_id
                                WHERE
                                    lrm.unit_id=22 AND DATE(lp.`datetime`)>='$tanggal_awal' AND DATE(lp.`datetime`)<='$tanggal_akhir';";
                $data = DB::select($queryString);

                $template   = 'template_laporan_ibs.xlsx';
                $filename   = 'Laporan_Ibs_' . date('YmdHis') . '.xlsx';

                header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/' . $template));

                $sheet = $spreadsheet->setActiveSheetIndex(0);
                $sheet->setCellValue('A10', 'Laporan Instalasi Bedah Sentral');
                $sheet->setCellValue('C12', Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));

                $number = 1;
                foreach ($data as $content) {
                    $row = 15 + $number;
                    $sheet->setCellValue('A' . $row, $number);
                    $sheet->setCellValue('B' . $row, $content->dokter_perujuk);
                    $sheet->setCellValue('C' . $row, $content->nama_pasien);
                    $sheet->setCellValue('D' . $row, $dentalRepo->getProsesing($content));
                    $sheet->setCellValue('E' . $row, $dentalRepo->getKeterangan($content));
                    $sheet->setCellValue('F' . $row, $dentalRepo->getVita($content));
                    $sheet->setCellValue('G' . $row, $dentalRepo->getElemenGigi($content));
                    $sheet->setCellValue('H' . $row, $content->no_rm);
                    $sheet->setCellValue('I' . $row, $dentalRepo->getMasuk($content));
                    $sheet->setCellValue('J' . $row, $dentalRepo->getJadi($content));
                    $sheet->setCellValue('K' . $row, ($dentalRepo->getIndikatorMutuChecklist($content) ? '✓' : ''));
                    $sheet->setCellValue('L' . $row, $content->total_lab_cost);
                    $sheet->setCellValue('M' . $row, $content->total_biaya_tambahan);
                    $sheet->setCellValue('N' . $row, $content->total_biaya_lab_dental);
                    $number++;
                }

                $styleArray = [
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                        ],
                    ],
                ];
                $sheet->getStyle('A15:N' . (($number - 1) + 15))->applyFromArray($styleArray);

                if (ob_get_contents()) ob_end_clean();
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');
                exit;
                dd($data);
                break;

            default:
                # code...
                break;
        }

        $template   = 'template_laporan_lab_dental.xlsx';
        $filename   = 'Laporan_Lab_Dental_' . date('YmdHis') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/' . $template));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A10', 'Laporan Lab Dental');
        $sheet->setCellValue('C12', Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));

        $number = 1;
        foreach ($data as $content) {
            $row = 15 + $number;
            $sheet->setCellValue('A' . $row, $number);
            $sheet->setCellValue('B' . $row, $content->dokter_perujuk);
            $sheet->setCellValue('C' . $row, $content->nama_pasien);
            $sheet->setCellValue('D' . $row, $dentalRepo->getProsesing($content));
            $sheet->setCellValue('E' . $row, $dentalRepo->getKeterangan($content));
            $sheet->setCellValue('F' . $row, $dentalRepo->getVita($content));
            $sheet->setCellValue('G' . $row, $dentalRepo->getElemenGigi($content));
            $sheet->setCellValue('H' . $row, $content->no_rm);
            $sheet->setCellValue('I' . $row, $dentalRepo->getMasuk($content));
            $sheet->setCellValue('J' . $row, $dentalRepo->getJadi($content));
            $sheet->setCellValue('K' . $row, ($dentalRepo->getIndikatorMutuChecklist($content) ? '✓' : ''));
            $sheet->setCellValue('L' . $row, $content->total_lab_cost);
            $sheet->setCellValue('M' . $row, $content->total_biaya_tambahan);
            $sheet->setCellValue('N' . $row, $content->total_biaya_lab_dental);
            $number++;
        }

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ],
            ],
        ];
        $sheet->getStyle('A15:N' . (($number - 1) + 15))->applyFromArray($styleArray);

        if (ob_get_contents()) ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function showUnit(int $id)
    {
        $data['logRekamMedis']  = LogRekamMedis::where('id', '=', $id)->firstOrFail();
        $masterForm             = file_get_contents(base_path("etc/forms/" . $data['logRekamMedis']->master_form . ".json"));
        $data['formRekamMedis'] = json_decode( $masterForm, true);
        $data['information']    = json_decode( $data['logRekamMedis']->information, true);
        $data['riwayatPasien']  = $data['logRekamMedis'];
        $data['finalisasi']     = $data['logRekamMedis'];
        return view('pages.rekamMedisDetailPerUnit', $data);
    }

    public function getDataReport($request) {
        $conditionWithIndikatorMutu = '';
        if (isset($request->indikator_mutu_filter) && $request->indikator_mutu_filter !== 'all') {
            $value = $request->indikator_mutu_filter === 'checked' ? "on" : "off";
            $conditionWithIndikatorMutu = '(log_rekam_medis.information LIKE \'%"custom_check_indikator_mutu_value":"' . $value . '"%\')';
        }

        if (isset($request->tanggal_awal) && isset($request->tanggal_akhir)) {
            $tanggal_awal = date('Y-m-d', strtotime($request->tanggal_awal));
            $tanggal_akhir = date('Y-m-d', strtotime($request->tanggal_akhir));
            $sintaxQuery =  "SELECT
                                log_rekam_medis.id, log_pendaftaran.nomor_pendaftaran, log_pendaftaran.pasien_type,
                                log_pendaftaran.datetime, log_pendaftaran.instalasi_id, log_pendaftaran.unit_id,
                                log_rekam_medis.tipe, log_rekam_medis.tanggal_mulai, log_rekam_medis.pasien_id,
                                IF(pasien.nama='~', log_rekam_medis.pasien, pasien.nama) AS nama_pasien,
                                IF(pasien.nomor_rm='blank', 'Pasien Lab Dental', pasien.nomor_rm) AS no_rm,
                                IFNULL(master_faskes_eksternal.nama, master_unit.unit) AS poli_perujuk,
                                COALESCE(master_dokter_eksternal.nama, u.name, u2.name, u3.name) AS dokter_perujuk,
                                log_rekam_medis.status, log_rekam_medis.information, log_rekam_medis.tanggal_selesai,
                                log_rekam_medis.log_pendaftaran_id, log_rekam_medis.estimasi,
                                IFNULL(SUM(view_tindakan.lab_cost), 0) + IFNULL(SUM(lt2.lab_cost),0) AS total_lab_cost,
                                IFNULL(SUM(view_tindakan.biaya_tambahan), 0) + IFNULL(SUM(ltd2.total_tarif),0) AS total_biaya_tambahan,
                                (IFNULL(SUM(view_tindakan.lab_cost), 0) + IFNULL(SUM(view_tindakan.biaya_tambahan), 0)) +
                                (IFNULL(SUM(lt2.lab_cost),0) + IFNULL(SUM(ltd2.total_tarif),0)) AS total_biaya_lab_dental
                            FROM log_rekam_medis
                                INNER JOIN log_pendaftaran ON log_pendaftaran.id=log_rekam_medis.log_pendaftaran_id
                                INNER JOIN master_unit ON master_unit.id=log_pendaftaran.unit_id
                                LEFT JOIN
                                    (SELECT lt.log_pendaftaran_id, lt.lab_cost, IFNULL(SUM(ltd.total_tarif),0) as biaya_tambahan
                                    FROM log_tindakan lt LEFT JOIN log_tindakan_dental ltd ON lt.id=ltd.log_tindakan_id
                                    GROUP BY lt.log_pendaftaran_id, lt.lab_cost) view_tindakan ON view_tindakan.log_pendaftaran_id=log_rekam_medis.log_pendaftaran_id
                                LEFT JOIN rujukan r ON r.riwayat_pasien_rujukan_id=log_rekam_medis.id AND r.riwayat_pasien_rujukan_type='log_rekam_medis'
                                LEFT JOIN riwayat_pasien rp ON r.riwayat_pasien_asal_id=rp.id AND r.riwayat_pasien_asal_type='riwayat_pasien'
                                LEFT JOIN log_tindakan lt2 ON rp.log_pendaftaran_id=lt2.log_pendaftaran_id AND lt2.lab_cost>0
                                LEFT JOIN log_tindakan_dental ltd2 ON lt2.id=ltd2.log_tindakan_id
                                LEFT JOIN master_faskes_eksternal ON log_pendaftaran.faskes_eksternal_id=master_faskes_eksternal.id
                                LEFT JOIN master_dokter_eksternal ON log_pendaftaran.dokter_eksternal_id=master_dokter_eksternal.id
                                LEFT JOIN (log_klinik_integrasi lk INNER JOIN users u ON lk.supervisor_id = u.id)
                                ON log_pendaftaran.id = lk.log_pendaftaran_id
                                LEFT JOIN (log_spesialis ls INNER JOIN users u2 ON ls.dokter_id = u2.id)
                                ON log_pendaftaran.id = ls.log_pendaftaran_id
                                LEFT JOIN (log_igd li INNER JOIN users u3 ON li.dokter_id = u3.id)
                                ON log_pendaftaran.id = li.log_pendaftaran_id
                                LEFT JOIN pasien ON log_rekam_medis.pasien_id=pasien.id
                            WHERE
                                log_rekam_medis.unit_id = 6 AND LEFT(log_rekam_medis.created_at, 10)>='$tanggal_awal' AND
                                LEFT(log_rekam_medis.created_at, 10)<='$tanggal_akhir' " . ($conditionWithIndikatorMutu !== '' ? " AND
                                $conditionWithIndikatorMutu" : "") . "
                            GROUP BY
                                log_rekam_medis.id, log_pendaftaran.nomor_pendaftaran, log_pendaftaran.pasien_type,
                                log_pendaftaran.datetime, log_pendaftaran.instalasi_id, log_pendaftaran.unit_id,
                                log_rekam_medis.tipe, log_rekam_medis.tanggal_mulai, log_rekam_medis.pasien_id,
                                IF(pasien.nama='~', log_rekam_medis.pasien, pasien.nama),
                                IF(pasien.nomor_rm='blank', 'Pasien Lab Dental', pasien.nomor_rm),
                                IFNULL(master_faskes_eksternal.nama, master_unit.unit),
                                COALESCE(master_dokter_eksternal.nama, u.name, u2.name, u3.name),
                                log_rekam_medis.status, log_rekam_medis.information, log_rekam_medis.tanggal_selesai,
                                log_rekam_medis.log_pendaftaran_id, log_rekam_medis.estimasi;";
        } else {
            $sintaxQuery = "SELECT
                                log_rekam_medis.id, log_pendaftaran.nomor_pendaftaran, log_pendaftaran.pasien_type,
                                log_pendaftaran.datetime, log_pendaftaran.instalasi_id, log_pendaftaran.unit_id,
                                log_rekam_medis.tipe, log_rekam_medis.tanggal_mulai, log_rekam_medis.pasien_id,
                                IF(pasien.nama='~', log_rekam_medis.pasien, pasien.nama) AS nama_pasien,
                                IF(pasien.nomor_rm='blank', 'Pasien Lab Dental', pasien.nomor_rm) AS no_rm,
                                IFNULL(master_faskes_eksternal.nama, master_unit.unit) AS poli_perujuk,
                                COALESCE(master_dokter_eksternal.nama, u.name, u2.name, u3.name) AS dokter_perujuk,
                                log_rekam_medis.status, log_rekam_medis.information, log_rekam_medis.tanggal_selesai,
                                log_rekam_medis.log_pendaftaran_id, log_rekam_medis.estimasi,
                                IFNULL(SUM(view_tindakan.lab_cost), 0) AS total_lab_cost,
                                IFNULL(SUM(view_tindakan.biaya_tambahan), 0) AS total_biaya_tamabahan,
                                (IFNULL(SUM(view_tindakan.lab_cost), 0) + IFNULL(SUM(view_tindakan.biaya_tambahan), 0)) AS total_biaya_lab_dental
                            FROM log_rekam_medis
                                INNER JOIN log_pendaftaran ON log_pendaftaran.id=log_rekam_medis.log_pendaftaran_id
                                INNER JOIN master_unit ON master_unit.id=log_pendaftaran.unit_id
                                LEFT JOIN
                                    (SELECT lt.log_pendaftaran_id, lt.lab_cost, IFNULL(SUM(ltd.total_tarif),0) as biaya_tambahan
                                    FROM log_tindakan lt LEFT JOIN log_tindakan_dental ltd ON lt.id=ltd.log_tindakan_id
                                    GROUP BY lt.log_pendaftaran_id, lt.lab_cost) view_tindakan ON view_tindakan.log_pendaftaran_id=log_rekam_medis.log_pendaftaran_id
                                LEFT JOIN master_faskes_eksternal ON log_pendaftaran.faskes_eksternal_id=master_faskes_eksternal.id
                                LEFT JOIN master_dokter_eksternal ON log_pendaftaran.dokter_eksternal_id=master_dokter_eksternal.id
                                LEFT JOIN (log_klinik_integrasi lk INNER JOIN users u ON lk.supervisor_id = u.id)
                                    ON log_pendaftaran.id = lk.log_pendaftaran_id
                                LEFT JOIN (log_spesialis ls INNER JOIN users u2 ON ls.dokter_id = u2.id)
                                    ON log_pendaftaran.id = ls.log_pendaftaran_id
                                LEFT JOIN (log_igd li INNER JOIN users u3 ON li.dokter_id = u3.id)
                                    ON log_pendaftaran.id = li.log_pendaftaran_id
                                LEFT JOIN pasien ON log_rekam_medis.pasien_id=pasien.id
                            WHERE
                                log_rekam_medis.unit_id = $request->unit_id" . ($conditionWithIndikatorMutu !== '' ? " AND
                                $conditionWithIndikatorMutu" : "") . "
                            GROUP BY
                                log_rekam_medis.id, log_pendaftaran.nomor_pendaftaran, log_pendaftaran.pasien_type,
                                log_pendaftaran.datetime, log_pendaftaran.instalasi_id, log_pendaftaran.unit_id,
                                log_rekam_medis.tipe, log_rekam_medis.tanggal_mulai, log_rekam_medis.pasien_id,
                                IF(pasien.nama='~', log_rekam_medis.pasien, pasien.nama),
                                IF(pasien.nomor_rm='blank', 'Pasien Lab Dental', pasien.nomor_rm),
                                IFNULL(master_faskes_eksternal.nama, master_unit.unit),
                                COALESCE(master_dokter_eksternal.nama, u.name, u2.name, u3.name),
                                log_rekam_medis.status, log_rekam_medis.information, log_rekam_medis.tanggal_selesai,
                                log_rekam_medis.log_pendaftaran_id, log_rekam_medis.estimasi;";
        }
        return DB::select($sintaxQuery);
    }

    public function oldGetDataReport($request) {
        $tanggal_awal = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir = date('Y-m-d', strtotime($request->tanggal_akhir));
        $sintaxQuery =  "SELECT
                            log_rekam_medis.id, log_pendaftaran.nomor_pendaftaran, log_pendaftaran.pasien_type,
                            log_pendaftaran.datetime, log_pendaftaran.instalasi_id, log_pendaftaran.unit_id,
                            log_rekam_medis.tipe, log_rekam_medis.tanggal_mulai, log_rekam_medis.tanggal_selesai, log_rekam_medis.pasien_id,
                            IF(pasien.nama='~', log_rekam_medis.pasien, pasien.nama) AS nama_pasien,
                            IF(pasien.nomor_rm='blank', 'Pasien Lab Dental', pasien.nomor_rm) AS no_rm,
                            IFNULL(master_faskes_eksternal.nama, master_unit.unit) AS poli_perujuk,
                            COALESCE(master_dokter_eksternal.nama, u.name, u2.name, u3.name) AS dokter_perujuk,
                            log_rekam_medis.status, log_rekam_medis.total
                        FROM log_rekam_medis
                            INNER JOIN log_pendaftaran ON log_pendaftaran.id=log_rekam_medis.log_pendaftaran_id
                            INNER JOIN master_unit ON master_unit.id=log_pendaftaran.unit_id
                            LEFT JOIN master_faskes_eksternal ON log_pendaftaran.faskes_eksternal_id=master_faskes_eksternal.id
                            LEFT JOIN master_dokter_eksternal ON log_pendaftaran.dokter_eksternal_id=master_dokter_eksternal.id
                            LEFT JOIN (log_klinik_integrasi lk INNER JOIN users u ON lk.supervisor_id = u.id)
                                ON log_pendaftaran.id = lk.log_pendaftaran_id
                            LEFT JOIN (log_spesialis ls INNER JOIN users u2 ON ls.dokter_id = u2.id)
                                ON log_pendaftaran.id = ls.log_pendaftaran_id
                            LEFT JOIN (log_igd li INNER JOIN users u3 ON li.dokter_id = u3.id)
                                ON log_pendaftaran.id = li.log_pendaftaran_id
                            LEFT JOIN pasien ON log_rekam_medis.pasien_id=pasien.id
                        WHERE
                            log_rekam_medis.unit_id = $request->unit_id
                            AND LEFT(log_rekam_medis.created_at, 10)>='$tanggal_awal' AND LEFT(log_rekam_medis.created_at, 10)<='$tanggal_akhir'
                            AND log_rekam_medis.status = 'Done'
                            AND log_rekam_medis.deleted_at IS NULL;";
        return DB::select($sintaxQuery);
    }

    public function updateCheckIndikatorMutu(Request $request, LogLabDentalRepository $logLabDentalRepository)
    {
        $update = $logLabDentalRepository->updateCheckIndikatorMutu($request->id, $request->condition);
        return response()->json([
            'status' => $update ? true : false,
            'message' => $update ? 'Berhasil mengubah data indikator mutu' : 'Gagal mengubah data indikator mutu'
        ]);
    }

    public function report(int $idUnit, Request $request)
    {
        $data['unit'] = MasterUnit::where('id', $idUnit)->first();
        switch ($data['unit']->log_type) {
            case LogType::IBS :
                $data['reportExcel'] = 'logRekamMedis/print/excel';
                $data['reportPdf'] = 'logRekamMedis/print/excel';
                break;

            case LogType::RAWAT_INAP :
                $data['reportExcel'] = 'rawatInap/print/excel/lapRawatInap';
                $data['reportPdf'] = 'rawatInap/print/pdf/lapRawatInap';
                break;

            default:
                # code...
                break;
        }
        return view('pages.reportRekamMedis', $data);
    }
}
