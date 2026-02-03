<?php

namespace App\Services;

use App\Karyawan;
use App\Location;
use App\LogOralScreening;
use App\LogPendaftaran;
use App\MasterTarif;
use App\MasterTindakan;
use App\MasterUnit;
use App\Pasien;
use App\PasienSimLama;
use App\RiwayatPasien;
use App\Models\LogType;

use App\Repositories\LogPendaftaranRepository;
use App\Repositories\LogRadiologiRepository;
use App\Repositories\LogSpesialisRepository;
use App\Repositories\LogTindakanRepository;
use App\Repositories\PasienRepository;
use App\Repositories\RekamMedisRepository;
use App\Repositories\RiwayatPasienRepository;
use App\Repositories\SatuSehatRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;
use Ramsey\Uuid\Uuid;

class PendaftaranService
{
    const INSTALASI_IGD         = 1;
    const INSTALASI_RAWAT_JALAN = 2;
    const INSTALASI_RAWAT_INAP  = 3;
    const INSTALASI_KLINIK_INTEGRASI = 4;
    const INSTALASI_RADIOLOGI   = 5;
    const FARMASI               = 8;
    const BILLING               = 17;

    const UNIT_ID_ORALSCREENING = 2;
    const TARIF_PASIEN_LAMA_ID  = 344;
    const TARIF_PASIEN_BARU_ID  = 343;

    protected $riwayatPasienRepository;
    protected $igdService;
    protected $oralScreeningService;
    protected $pasienRepository;
    protected $logPendaftaranRepository;
    protected $logRadiologiRepository;
    protected $logSpesialisRepository;
    protected $rawatInapService;
    protected $klinikIntegrasiService;
    protected $radiologiService;
    protected $farmasiService;
    protected $billingService;
    protected $bpjsVclaimService;
    protected $logTindakanRepository;
    protected $rekamMedisRepository;
    protected $satuSehatRepository;

    public function __construct(
        RiwayatPasienRepository $riwayatPasienRepository,
        LogPendaftaranRepository $logPendaftaranRepository,
        LogRadiologiRepository $logRadiologiRepository,
        LogSpesialisRepository $logSpesialisRepository,
        LogTindakanRepository $logTindakanRepository,
        IgdService $igdService,
        OralScreeningService $oralScreeningService,
        PasienRepository $pasienRepository,
        RawatInapService $rawatInapService,
        KlinikIntegrasiService $klinikIntegrasiService,
        RadiologiService $radiologiService,
        FarmasiService $farmasiService,
        BillingService $billingService,
        BpjsVclaimService $bpjsVclaimService,
        RekamMedisRepository $rekamMedisRepository,
        SatuSehatRepository $satuSehatRepository
    ) {
        $this->riwayatPasienRepository  = $riwayatPasienRepository;
        $this->igdService               = $igdService;
        $this->oralScreeningService     = $oralScreeningService;
        $this->pasienRepository         = $pasienRepository;
        $this->logPendaftaranRepository = $logPendaftaranRepository;
        $this->logRadiologiRepository   = $logRadiologiRepository;
        $this->logSpesialisRepository   = $logSpesialisRepository;
        $this->logTindakanRepository    = $logTindakanRepository;
        $this->rawatInapService         = $rawatInapService;
        $this->klinikIntegrasiService   = $klinikIntegrasiService;
        $this->radiologiService         = $radiologiService;
        $this->farmasiService           = $farmasiService;
        $this->billingService           = $billingService;
        $this->bpjsVclaimService        = $bpjsVclaimService;
        $this->rekamMedisRepository     = $rekamMedisRepository;
        $this->satuSehatRepository      = $satuSehatRepository;
    }

    /**
     * @param  Request $request
     * @return mixed
     * @throws Exception
     */
    public function createPendaftaran(Request $request, $fromOld = false)
    {
        $status_pasien = 'Pasien Lama';
        if ($fromOld == true) {
            $pasienId = $this->pasienRepository->createWithOld($request)->id;
        } else {
            $pasienId = $request->pasien_id;
            $pasien = Pasien::where('id', $request->pasien_id)->first();
        }

        if (empty($pasienId) || $pasienId == null) {
            if ($request->pasienType == 'pasien_luar') {
                $pasien = $this->pasienRepository->createPasienLuar($request);
                $pasienId = (isset($pasien->id)) ? $pasien->id : null;
            } else {
                $pasien = $this->pasienRepository->create($request);
                $pasienId = (isset($pasien->id)) ? $pasien->id : null;
                $status_pasien = 'Pasien Baru';
            }
        } else {
            $pasien = Pasien::where('id', $pasienId)->first();
        }
        $request->request->add(['status_pasien' => $status_pasien]);

        // get id nakes dan pasien satu sehat
        if ($request->ktp_old != '' && $request->ktp != $request->ktp_old) {
            $updateNikPasien = Pasien::where('id', $request->pasien_id)->update(['ktp' => $request->ktp_old]);
            $pasien = Pasien::where('id', $pasienId)->first();
        }

        // check noPeserta BPJS
        if ($pasien->no_bpjs == null AND isset($request->noPeserta) AND $request->noPeserta != null) {
            $updateBpjsPasien = Pasien::where('id', $request->pasien_id)->update(['no_bpjs' => $request->noPeserta]);
        }

        $namaPasien = $pasien->nama;
        $ktpPasien = $pasien->ktp;

        if ($request->instalasi_id == "2" || $request->instalasi_id == "4")
        {
            $uuid = Uuid::uuid4()->toString();
            $waktuDatang = Carbon::now()->toIso8601String();
            $tanggalKunjungan = Carbon::now()->isoFormat('dddd, D MMMM Y');

            $nakes_id = ($request->instalasi_id == "4") ? $request->supervisor_id : $request->dokter_id;
            $nakes = Karyawan::where('id', $nakes_id)->first();
            $namaNakes = $nakes->name;
            $ktpNakes = $nakes->nik;

            if($request->instalasi_id == "2"){
                $instalasi = 'Instalasi Rawat Jalan';
            }elseif($request->instalasi_id == "4"){
                $instalasi = "Instalasi Klinik Integrasi";
            }

            $location = Location::where('name', $instalasi)->get(['name', 'reference_id']);
            $idLokasi = $location[0]->reference_id;
            $namaLokasi = $location[0]->name;

            $this->satuSehatRepository->createLogSatuSehat(
                $uuid,
                $namaNakes,
                $ktpNakes,
                $namaPasien,
                $ktpPasien,
                $waktuDatang,
                $idLokasi,
                $namaLokasi,
                $tanggalKunjungan
            );
        }

        if (isset($request->penanggung_jawab_nama)) {
            $information_penannggungjawab = array(
                'penanggung_jawab_nama'         => $request->penanggung_jawab_nama,
                'penanggung_jawab_ktp'          => $request->penanggung_jawab_ktp,
                'penanggung_jawab_umur'         => $request->penanggung_jawab_umur,
                'penangung_jawab_hubungan'      => $request->penanggung_jawab_hubungan,
                'penanggung_jawab_alamat'       => $request->penanggung_jawab_alamat,
                'penanggung_jawab_pekerjaan'    => $request->penanggung_jawab_pekerjaan
            );
        } else {
            $information_penannggungjawab = array();
        }
        if (isset($request->mahasiswa_id)) {
            $information_mahasiswa = array(
                'mahasiswa_id' => $request->mahasiswa_id,
                'supervisor_id' => $request->supervisor_id,
            );
        } else {
            $information_mahasiswa = array();
        }

        $information = array_merge($information_penannggungjawab, $information_mahasiswa);

        // Jika pendaftaran online, maka tidak memakai auth, jadi userId adalah pasien_id
        $userId     = (Auth::check() ? Auth::user()->id : $request->pasien_id);
        $request->pasien_type = ($request->pasien_type == 'pasien_luar') ? $request->pasien_type : 'pasien';

        if ($request->instalasi_pasien_luar == 'false') {
            if ($request->unit_id) {
                $pendaftaranId = $this->createLogPendaftaran($pasienId, $request->instalasi_id, $request->unit_id, $information, $userId, $status_pasien, $request->pasienType, $uuid, null, null, $request->tipe, $request->noSep, $request->noPeserta);
                $unitId = $request->unit_id;
            } else if ($request->igd_type) {
                $pendaftaranId = $this->createLogPendaftaran($pasienId, $request->instalasi_id, $request->igd_type, $information, $userId, $status_pasien, $request->pasienType, null, null, null, $request->tipe, $request->noSep, $request->noPeserta);
                $unitId = $request->igd_type;
            } else if ($request->instalasi_id==3) {
                $pendaftaranId = $this->createLogPendaftaran($pasienId, $request->instalasi_id, 19, $information, $userId, $status_pasien, $request->pasienType, null, null, null, $request->tipe, $request->noSep, $request->noPeserta);
                $unitId = 19;
            } else if ($request->klinik_integrasi) {
                $pendaftaranId = $this->createLogPendaftaran($pasienId, $request->instalasi_id, $request->klinik_integrasi, $information, $userId, $status_pasien, $request->pasienType, $uuid, null, null, $request->tipe, $request->noSep, $request->noPeserta);
                $unitId = $request->klinik_integrasi;
            }
        } else {
            if ($request->radiologi) {
                $pendaftaranId = $this->createLogPendaftaran($pasienId, $request->instalasi_id, $request->radiologi, $information, $userId, $status_pasien, $request->pasienType, null, $request->dokter_perujuk, $request->faskes_perujuk);
                $unitId = $request->radiologi;
            } else if ($request->unit_id_luar) {
                $pendaftaranId = $this->createLogPendaftaran($pasienId, $request->instalasi_id, $request->unit_id_luar, $information, $userId, $status_pasien, $request->pasienType, null, $request->dokter_perujuk, $request->faskes_perujuk);
                $unitId = $request->unit_id_luar;
            }
        }

        if (isset($request->isBpjs)) {
            $createdSep = $this->bpjsVclaimService->createBpjsVclaim($pendaftaranId, $pasien->nomor_rm, $request);
        }
        switch ($request->instalasi_id) {
            case PendaftaranService::INSTALASI_IGD:
                $this->igdService->createLogIgd($pendaftaranId, $request->igd_type, Auth::user()->id, $pasienId, $request->keluhan, $unitId);
                break;

            case PendaftaranService::INSTALASI_RAWAT_INAP:
                //oralScreeaningGetLastId
                if ($request->oral_screening == 'on') {
                    $oralScreeaningGetLastId  = LogOralScreening::where('pasien_id', '=', $pasienId)
                        ->orderBy('id', 'desc')->first();
                    if ($oralScreeaningGetLastId != null) {
                        $information = $oralScreeaningGetLastId->information;
                        $informationDecode = json_decode($information, true);
                        $informationDecode['oral_screening_id'] = (isset( $informationDecode['oral_screening_id']) ? intval($informationDecode['oral_screening_id'], 10) : 0) + 1;
                        $information = json_encode($informationDecode);
                    } else {
                        $information = '[]';
                    }
                    $this->oralScreeningService->createOralScreening($pendaftaranId, Auth::user()->id, $pasienId, $request->tipe_pasien, $unitId, $information);
                } else {
                    $oralScreeaningGetLastId  = LogOralScreening::where('pasien_id', '=', $pasienId)->orderBy('id', 'desc')->first();
                    $newRiwayatPasien = $this->riwayatPasienRepository->create(
                        $pendaftaranId,
                        PendaftaranService::UNIT_ID_ORALSCREENING,
                        $pasienId,
                        '',
                        'Asesmen Awal Gigi dan Mulut',
                        'log_oral_screening',
                        $oralScreeaningGetLastId->id,
                        ''
                    );
                    $riwayatId = $newRiwayatPasien->id;
                    DB::update("UPDATE riwayat_pasien SET log_status='Done' WHERE id=$riwayatId;");
                }
                $this->createLogPemeriksaanFisik($request, $pendaftaranId, $pasienId);
                $this->rawatInapService->createRawatInap($pendaftaranId, Auth::user()->id, $pasienId, $unitId, $request);
                break;
            case PendaftaranService::INSTALASI_RAWAT_JALAN:
                //oralScreeaningGetLastId
                if ($request->instalasi_pasien_luar == 'false') {
                    if ($request->oral_screening == 'on') {
                        $oralScreeaningGetLastId  = LogOralScreening::where('pasien_id', '=', $pasienId)
                            ->orderBy('id', 'desc')->first();
                        if ($oralScreeaningGetLastId != null) {
                            $information = $oralScreeaningGetLastId->information;
                            $informationDecode = json_decode($information, true);
                            $informationDecode['oral_screening_id'] = (int) $informationDecode['oral_screening_id'] + 1;
                            $information = json_encode($informationDecode);
                        } else {
                            $information = '[]';
                        }
                        $this->oralScreeningService->createOralScreening($pendaftaranId, Auth::user()->id, $pasienId, $request->tipe_pasien, $unitId, $information);
                    } else {
                        $oralScreeaningGetLastId  = LogOralScreening::where('pasien_id', '=', $pasienId)
                            ->orderBy('id', 'desc')->first();
                        $newRiwayatPasien = $this->riwayatPasienRepository->create(
                            $pendaftaranId,
                            PendaftaranService::UNIT_ID_ORALSCREENING,
                            $pasienId,
                            '',
                            'Oral Screening',
                            'log_oral_screening',
                            $oralScreeaningGetLastId->id,
                            ''
                        );
                        $riwayatId = $newRiwayatPasien->id;
                        DB::update("UPDATE riwayat_pasien SET log_status='Done' WHERE id=$riwayatId;");
                    }
                    $this->createLogPemeriksaanFisik($request, $pendaftaranId, $pasienId);
                    $this->createUnitLog($pendaftaranId, Auth::user()->id, $pasienId, $request->unit_id, $request);
                } else {
                    $this->createLogPemeriksaanFisik($request, $pendaftaranId, $pasienId);
                    $this->createUnitLog($pendaftaranId, Auth::user()->id, $pasienId, $request->unit_id_luar, $request, $request->pasienType);
                }
                break;

            case PendaftaranService::INSTALASI_KLINIK_INTEGRASI:

                //oralScreeaningGetLastId
                if ($request->oral_screening == 'on') {
                    $this->oralScreeningService->createOralScreening($pendaftaranId, Auth::user()->id, $pasienId, $request->tipe_pasien, $unitId);
                } else {
                    $oralScreeaningGetLastId  = LogOralScreening::where('pasien_id', '=', $pasienId)
                        ->orderBy('id', 'desc')->first();
                    $newRiwayatPasien = $this->riwayatPasienRepository->create(
                        $pendaftaranId,
                        PendaftaranService::UNIT_ID_ORALSCREENING,
                        $pasienId,
                        '',
                        'Oral Screening',
                        'log_oral_screening',
                        $oralScreeaningGetLastId->id,
                        ''
                    );
                    $riwayatId = $newRiwayatPasien->id;
                    DB::update("UPDATE riwayat_pasien SET log_status='Done' WHERE id=$riwayatId;");
                }
                $this->createLogPemeriksaanFisik($request, $pendaftaranId, $pasienId);
                $this->klinikIntegrasiService->createKlinikIntegrasi($pendaftaranId, Auth::user()->id, $pasienId, $unitId, $request->mahasiswa_id, $request->supervisor_id);
                break;

            case PendaftaranService::INSTALASI_RADIOLOGI:
                $checkTarif = MasterTarif::where('tindakan_id', '=', $request->jenis_pemeriksaan_radiologi[0])
                        ->where('tarif_jenis_id', '=', 1)
                        ->with('masterTindakan')
                        ->count();
                if ($checkTarif>0) {
                    $log_id = $this->createUnitLog($pendaftaranId, Auth::user()->id, $pasienId, $request->radiologi, $request, $request->pasienType);
                    for ($index = 0, $total = count($request->jenis_pemeriksaan_radiologi); $index < $total; $index++) {
                        $masterTarif = MasterTarif::where('tindakan_id', '=', $request->jenis_pemeriksaan_radiologi[$index])
                            ->where('tarif_jenis_id', '=', $request->rujukan_jenis_tarif_id)
                            ->with('masterTindakan')->with('jenisTarif')->first();

                        //menyamakan request pada logTindakanRepository
                        $tindakanInfo = $request->all();
                        unset($tindakanInfo['_token']);
                        unset($tindakanInfo['_method']);
                        $addInfo = array(
                            'log_pendaftaran_id' => $pendaftaranId,
                            'pasien_id' => $pasienId,
                            'jumlah' => 1,
                            'informasi_biaya_tindakan' => json_encode($masterTarif),
                            'biaya_tindakan' => $masterTarif->tarif_pembulatan,
                            'tindakan_id' => $request->jenis_pemeriksaan_radiologi[$index],
                            'keterangan_tindakan' => ''
                        );

                        $tindakanInfo = array_merge($tindakanInfo, $addInfo);
                        $tindakanInfo = json_decode(json_encode($tindakanInfo), FALSE);

                        $this->logTindakanRepository->simpanTindakan($tindakanInfo, 'Radiologi', 'log_radiologi', $log_id->log_id);
                    }
                } else {
                    throw new Exception("Tarif belum tersetting");
                }
                break;

            default:
                break;
        }

        if ($request->instalasi_id != PendaftaranService::INSTALASI_RADIOLOGI) {
            $this->farmasiService->createLogFarmasi($pendaftaranId, PendaftaranService::FARMASI, $pasienId);
        }
        $this->billingService->createLogBilling($pendaftaranId, PendaftaranService::BILLING, $pasienId, $request->pasienType);

        return $pendaftaranId;
    }

    /**
     * PEngecekan jika identitas pasien sudah terdaftar atau belum
     *
     * @param  Request $request
     * @throws Exception
     */
    public function validateNewPasien(Request $request)
    {
        if (!empty($request->pasien_id)) {
            return;
        }

        if (empty($request->ktp) && empty($request->sim) && empty($request->passport)) {
            if ($request->tipe_pasien == 'Pediatric') {
                // Tetap bisa registrasi tanpa tanda pengenal
            } else {
                throw new \Exception('Setidaknya harus memiliki satu Tanda Pengenal (KTP/SIM/Passport).');
            }
        } else {
            if ($this->pasienRepository->isPasienIdentityRegistered($request->ktp, $request->sim, $request->passport)) {
                throw new \Exception('Pasien sudah terdaftar');
            }
        }
    }

    /**
     * Membuat log unit untuk rawat jalan
     *
     * @param  int     $pendaftaranId
     * @param  int     $userId
     * @param  int     $pasienId
     * @param  int     $unitId
     * @param  Request $request
     * @throws  Exception
     */
    public function createUnitLog(int $pendaftaranId, int $userId, int $pasienId, int $unitId, $request, string $pasienType = 'pasien')
    {
        try {
            $logType = null;
            $logTable = null;
            $logId = null;
            switch ($unitId) {
                case MasterUnit::RADIOLOGI_ID:
                    $log = $this->logRadiologiRepository->create(
                        $pendaftaranId,
                        $userId,
                        $pasienId,
                        [
                            'teknik_radiologi_id' => ($pasienType == 'pasien_luar') ? $request->jenis_pemeriksaan_radiologi[0] : $request->teknik_radiologi_id[0]
                        ],
                        $pasienType,
                        $request->rujukan_jenis_tarif_id
                    );
                    $logId = (isset($log->id)) ? $log->id : null;
                    $logType = LogType::RADIOLOGI;
                    $logTable = 'log_radiologi';
                    break;
                case MasterUnit::RAWAT_INAP:
                    // TODO:: Coba validasi lagi untuk codingan ini
                    $log = $this->logRadiologiRepository->create(
                        $pendaftaranId,
                        $userId,
                        $pasienId,
                        MasterUnit::RAWAT_INAP
                    );
                    $logId = (isset($log->id)) ? $log->id : null;
                    $logType = LogType::RAWAT_INAP;
                    $logTable = 'log_rawat_inap';
                    break;
                default:
                    $log = $this->logSpesialisRepository->create(
                        $pendaftaranId,
                        $userId,
                        $pasienId,
                        [
                            'unit_id' => $unitId,
                            'pasien_type' => $pasienType
                        ],
                    );
                    if ($request->dokter_id) {
                        $log->information = json_encode(
                            [
                                'dokter_id' => $request->dokter_id
                            ]
                        );
                        $log->dokter_id = $request->dokter_id;
                        $log->save();
                    }
                    $logId = (isset($log->id)) ? $log->id : null;
                    $logType = LogType::SPESIALIS;
                    $logTable = 'log_spesialis';
            }

            if ($logTable == null || $logId == null || $logType == null) {
                throw new \Exception('Unit tidak ditemukan');
            }
            return $this->riwayatPasienRepository->create(
                $pendaftaranId,
                $unitId,
                $pasienId,
                '',
                $logType,
                $logTable,
                $logId,
                '',
                null,
                null,
                $pasienType
            );
        } catch (\Exception $e) {
            return response()->json(
                [
                    'error' => $e->getLine() . '--' . $e->getMessage()
                ]
            );
        }
    }

    /**
     * Membuat log pendaftaran pasien
     *
     * @param $pasienId
     * @param $instalasiId
     * @return mixed
     */
    public static function createLogPendaftaran($pasienId, $instalasiId, $unitId, $information, $userId, $status_pasien, $pasienType = 'pasien', $uuid = null, $dokterEksternal = null, $faskesEksternal = null, $tipe = 'UMUM', $noSep = null, $noPeserta = null)
    {
        try {
            $logPendaftaranRepository = new LogPendaftaranRepository;
            $riwayatPasienRepository = new RiwayatPasienRepository;

            $pendaftaranId = $logPendaftaranRepository->create(
                $pasienId,
                $instalasiId,
                $unitId,
                $information,
                $status_pasien,
                null,
                $pasienType,
                $dokterEksternal,
                $faskesEksternal,
                $uuid,
                $noSep,
                $noPeserta,
                $tipe
            );
            $pendaftaranId = (isset($pendaftaranId->id)) ? $pendaftaranId->id : null;

            $riwayatPasienRepository->create(
                $pendaftaranId,
                $unitId,
                $pasienId,
                '',
                'Pendaftaran',
                'log_pendaftaran',
                $pendaftaranId,
                '',
                null,
                null,
                $pasienType,
                $dokterEksternal,
                $faskesEksternal,
            );

            $checkPasien = LogPendaftaran::where('pasien_id', $pasienId)->count();

            if ($checkPasien > 1) {
                $tarifPendaftaran = MasterTindakan::where('id', PendaftaranService::TARIF_PASIEN_LAMA_ID)->first();
                $logPendaftaranRepository->tarifPendaftaran($pendaftaranId, $pasienId, $tarifPendaftaran, $userId);
            } else {
                $tarifPendaftaran = MasterTindakan::where('id', PendaftaranService::TARIF_PASIEN_BARU_ID)->first();
                $logPendaftaranRepository->tarifPendaftaran($pendaftaranId, $pasienId, $tarifPendaftaran, $userId);
            }

            $riwayatPasienRepository->insertTotalCost($pendaftaranId, $pendaftaranId, $tarifPendaftaran->harga);

            return $pendaftaranId;
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getLine() . '--' . $e->getMessage()
            ]);
        }
    }


    /**
     * @param  Request $request
     * @return mixed
     * @throws Exception
     */
    public function importData($request, $pasienId, $pasienType = 'pasien')
    {
        try {
            DB::beginTransaction();
            $instalasiType = MasterUnit::where('id', '=', $request->unit_id)->first()->log_table;
            switch ($instalasiType) {
                case 'log_igd':
                    $instalasiId = 1;
                    $pendaftaranId = $this->importDataLogPendaftaran($request, $instalasiId, $pasienId, $pasienType);
                    $unitId = $request->unit_id;
                    $this->_validateAndCreateOralSCreening($request, $pendaftaranId, $pasienId, $unitId, $pasienType);
                    $this->igdService->createLogIgd($pendaftaranId, $request->unit_id, Auth::user()->id, $pasienId, '', $unitId, $pasienType);
                    break;
                case 'log_spesialis':
                    $instalasiId = 2;
                    $pendaftaranId = $this->importDataLogPendaftaran($request, $instalasiId, $pasienId, $pasienType);
                    $unitId = $request->unit_id;
                    $request->teknik_radiologi_id = null;
                    $this->_validateAndCreateOralSCreening($request, $pendaftaranId, $pasienId, $unitId, $pasienType);
                    $this->createUnitLog($pendaftaranId, Auth::user()->id, $pasienId, $request->unit_id, $request, $pasienType);
                    break;
                case 'log_rawat_inap':
                    $instalasiId = 3;
                    $pendaftaranId = $this->importDataLogPendaftaran($request, $instalasiId, $pasienId, $pasienType);
                    $unitId = $request->unit_id;
                    $this->_validateAndCreateOralSCreening($request, $pendaftaranId, $pasienId, $unitId, $pasienType);
                    $this->rawatInapService->createRawatInap($pendaftaranId, Auth::user()->id, $pasienId, $unitId, $pasienType);
                    break;
                default:
            }

            $this->farmasiService->createLogFarmasi($pendaftaranId, PendaftaranService::FARMASI, $pasienId);
            $this->billingService->createLogBilling($pendaftaranId, PendaftaranService::BILLING, $pasienId);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return false;
        }

        return $pendaftaranId;
    }

    /**
     * Create data oralscreening from online registration
     *
     * @param $request       menerima data
     * @param $pendaftaranId id pendaftaran
     * @param $pasienId      id pasien
     * @param $unitId        id unit
     *
     * @return mixed
     */
    private function _validateAndCreateOralSCreening($request, $pendaftaranId, $pasienId, $unitId, $pasienType = 'pasien')
    {
        if ($request->nomor_rm == '' || $request->nomor_rm == null) {
            $age = Carbon::parse($request->pasienTemp->tanggal_lahir)->age;
            switch ($age) {
                case $age < 17:
                    $tipePasien = 'Pediatric';
                    break;
                case $age >= 17 && $age < 65:
                    $tipePasien = 'Dewasa';
                    break;
                case $age >= 65:
                    $tipePasien = 'Geriatri';
                    break;
                default:
            }
            return $this->oralScreeningService->createOralScreening($pendaftaranId, Auth::user()->id, $pasienId, $tipePasien, $unitId);
        } else {
            $lastOralScreening = LogOralScreening::where('pasien_id', '=', $pasienId)
                ->with('pasien')
                ->orderBy('id', 'desc')->first();
            if ($lastOralScreening) {
                if (Carbon::parse($lastOralScreening->datetime)->diffInMonths(Carbon::now()) > 3) {
                    return $this->oralScreeningService->createOralScreening($pendaftaranId, Auth::user()->id, $pasienId, $lastOralScreening->tipe_pasien, $unitId);
                } else {
                    return RiwayatPasien::create(
                        [
                            'log_pendaftaran_id'    => $pendaftaranId,
                            'unit_id'               => PendaftaranService::UNIT_ID_ORALSCREENING,
                            'pasien_type'           => $pasienType,
                            'pasien_id'             => $pasienId,
                            'nomor_rm'              => $lastOralScreening->pasien->nomor_rm,
                            'log_type'              => 'Oral Screening',
                            'log_table'             => 'log_oral_screening',
                            'log_id'                => $lastOralScreening->id,
                            'log_status'            => 'Done',
                            'nomor_referensi'       => '',
                            'datetime'              => now(),
                            'total_cost'            => 0,
                            'sort_riwayat_pasien'   => 0
                        ]
                    );
                }
            } else {
                $age = Carbon::parse(Pasien::where('id', '=', $pasienId)->first()->tanggal_lahir)->age;
                switch ($age) {
                    case $age < 17:
                        $tipePasien = 'Pediatric';
                        break;
                    case $age >= 17 && $age < 65:
                        $tipePasien = 'Dewasa';
                        break;
                    case $age >= 65:
                        $tipePasien = 'Geriatri';
                        break;
                    default:
                }
                return $this->oralScreeningService->createOralScreening($pendaftaranId, Auth::user()->id, $pasienId, $tipePasien, $unitId);
            }
        }

        return true;
    }

    // TODO: Apakah masih dipakai? Jika tidak sebaiknya dihapus saja
    public function importDataLogPendaftaran($data, $instalasiId, $pasienId, $pasienType = 'pasien')
    {
        $pendaftaranId = LogPendaftaran::create(
            [
                'nomor_pendaftaran' => $data->nomor_pendaftaran,
                'pasien_type' => $pasienType,
                'pasien_id' => $pasienId,
                'nomor_rm' => $data->nomor_rm,
                'datetime' => $data->datetime,
                'user_id' => Auth::user()->id,
                'instalasi_id' => $instalasiId,
                'unit_id' => $data->unit_id,
                'information' => '[]',
                'referensi_id' => null,
            ]
        )->id;

        $this->riwayatPasienRepository->create(
            $pendaftaranId,
            $data->unit_id,
            $pasienId,
            '',
            'Pendaftaran',
            'log_pendaftaran',
            $pendaftaranId,
            '',
            null,
            null,
            $pasienType,
        );

        $checkPasien = LogPendaftaran::where('pasien_id', $pasienId)->count();
        if ($checkPasien > 1) {
            $tarifPendaftaran = MasterTindakan::where('id', PendaftaranService::TARIF_PASIEN_LAMA_ID)->first();
            $this->logPendaftaranRepository->tarifPendaftaran($pendaftaranId, $pasienId, $tarifPendaftaran, Auth::user()->id);
        } else {
            $tarifPendaftaran = MasterTindakan::where('id', PendaftaranService::TARIF_PASIEN_BARU_ID)->first();
            $this->logPendaftaranRepository->tarifPendaftaran($pendaftaranId, $pasienId, $tarifPendaftaran, Auth::user()->id);
        }

        $this->riwayatPasienRepository->insertTotalCost($pendaftaranId, $pendaftaranId, $tarifPendaftaran->harga);
        $this->riwayatPasienRepository->changeStatusPendaftaran($pendaftaranId, $pendaftaranId);


        return $pendaftaranId;
    }

    public function validatePasienFromOldSim($request)
    {
        try {
            $pasienLama = PasienSimLama::where('id', '=', $request->pasien_id)->first();
            if (Pasien::where('nama', $pasienLama->nm)->where('nomor_rm', $pasienLama->kd)->count() == 0) {
                return $this->createPendaftaran($request, true);
            } else {
                return false;
            }
        } catch (\Exception $e) {
            throw $e;
            return false;
        }
    }

    /**
     * PEngecekan jika identitas pasien sudah terdaftar atau belum
     *
     * @param  Request $request
     * @throws Exception
     */
    public function validateNewPasienLuar(Request $request)
    {
        if (!empty($request->pasien_id)) {
            return;
        }

        if (empty($request->ktp)) {
            throw new \Exception('Setidaknya harus memiliki satu Tanda Pengenal (KTP/SIM/Passport).');
        } else {
            if (Pasien::where('ktp', $request->ktp)->where('pasien_type', 'pasien_luar')->count() != 0) {
                throw new \Exception('Pasien sudah terdaftar');
            }
        }
    }

    public function createLogPemeriksaanFisik(Request $request, $pendaftaranId, $pasienId)
    {
        // BEGIN::Pemeriksaan Fisik/Assessment Ulang
            $informasiUnit = MasterUnit::where('id', 21)->first();
            $createdPemeriksaanFisik = $this->rekamMedisRepository->create($request ,$pendaftaranId, 'Pemeriksaan Fisik', $informasiUnit, $pasienId, 'Ready');
            $newRiwayatPasien = $this->riwayatPasienRepository->create(
                $pendaftaranId,
                21,
                $pasienId,
                '',
                logType::ASSESSMENT_ULANG,
                'log_rekam_medis',
                $createdPemeriksaanFisik->id,
                ''
            );
        // END::Pemeriksaan Fisik/Assessment Ulang
        return true;
    }
}
