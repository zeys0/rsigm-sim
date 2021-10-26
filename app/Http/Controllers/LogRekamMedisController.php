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

class LogRekamMedisController extends Controller
{
    // protected $igdService;

    // public function __construct(IgdService $igdService)
    // {
    //     parent::__construct();
    //     $this->igdService = $igdService;
    // }

    public function index()
    {
        return view('pages.rekamMedisDetail');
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

}
