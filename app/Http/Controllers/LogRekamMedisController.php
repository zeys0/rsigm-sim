<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Responses\IgdFormResponse;
use App\Http\Responses\RadiologiFormResponse;
use App\Http\Responses\SpesialisFormResponse;
use App\Http\Responses\KlinikIntegrasiFormResponse;
use App\Http\Responses\OralScreeningFormResponse;


use App\Users;
use App\LogPendaftaran;
use App\LogRekamMedis;

use App\MasterUnit;
use App\RiwayatPasien;
use App\MasterTindakan;
use App\Kamar;
use App\Karyawan;
use App\LogBahan;
use App\LogRawatInap;
use App\LogFarmasi;
use App\LogBilling;
use App\LogKlinikIntegrasi;
use App\LogTindakan;
use App\LogTindakanKaryawan;
use App\LogOdontogram;
use App\Models\LogType;

use Carbon\Carbon;

use Datatables;
use Illuminate\Support\Facades\DB;
use View;
use Illuminate\Support\Facades\Auth;


class LogRekamMedisController extends Controller
{
    // protected $igdService;

    // public function __construct(IgdService $igdService)
    // {
    //     parent::__construct();
    //     $this->igdService = $igdService;
    // }

    public function index(string $id)
    {
        // $test = LogRekamMedis::where('log_pendaftaran_id', 2601)->with('tindakan')->get();
        // dd($test);
        $logPendaftaran = LogPendaftaran::where('id', '=', $id)->firstOrFail();
        return view('pages.rekamMedisDetail', compact('logPendaftaran'));
    }

    public function store(Request $request)
    {
        // Create data rekam medis baru
    }

    public function show(int $id)
    {
        $data['logRekamMedis']  = LogRekamMedis::where('id', '=', $id)->firstOrFail();
        $masterForm             = file_get_contents(base_path("etc/forms/" . $data['logRekamMedis']->master_form . ".json"));
        $data['formRekamMedis'] = json_decode( $masterForm, true);
        $data['information']    = json_decode( $data['logRekamMedis']->information, true);
        $data['riwayatPasien']  = $data['logRekamMedis'];
        $data['finalisasi']     = $data['logRekamMedis'];
        return view('pages.formRekamMedis', $data);
    }

    public function update(Request $request)
    {
        if (!isset($request->dokter_id) || $request->dokter_id == null) {
            $response = [
                'status'    => false,
                'message'   => 'Data Dokter tidak boleh kosong.',
                'note'      => ''
            ];
        } else {
            $information = array_filter($request->all());
            unset($information['_token']);
            unset($information['_method']);
            unset($information['rekam_medis_id']);

            DB::beginTransaction();

            try {
                $updateResult = LogRekamMedis::where('id', $request->rekam_medis_id)
                    ->update(
                        [
                            'dokter_id'     => $request->dokter_id,
                            'keluhan_utama' => $request->keluhan_utama,
                            'information'   => json_encode($information)
                        ]
                );


                // Simpan Tindakan
                if (isset($request->tindakan_id) ) {
                    if (empty($request->tenaga_medis_id) || empty($request->sebagai)) {
                        $response   = array(
                            'status'        => false,
                            'message'       => 'Mohon, masukan nama atau status tenaga medis',
                        );
                        return response()->json($response);
                    }
                    $infoTindakan = json_decode($request->informasi_biaya_tindakan);
                    $pph = ($infoTindakan->jasa_medis * $request->jumlah) / 2 * 0.05;
                    $LogTindakanId = LogTindakan::create(
                        [
                            'log_type'          => 'Rekam Medis',
                            'log_table'         => 'log_rekam_medis',
                            'log_pendaftaran_id'=> $request->log_pendaftaran_id,
                            'log_id'            => $request->rekam_medis_id,
                            'pasien_id'         => $request->pasien_id,
                            'tindakan_id'       => $request->tindakan_id,
                            'tarif_jenis_id'    => $infoTindakan->tarif_jenis_id,
                            'keterangan'        => $request->keterangan_tindakan,
                            'kode_tindakan'     => $infoTindakan->master_tindakan->kode_tindakan,
                            'nama_tindakan'     => $infoTindakan->master_tindakan->tindakan,
                            'nama_tarif_jenis'  => $infoTindakan->jenis_tarif->nama_tarif_jenis,
                            'fixed_cost'        => $infoTindakan->fixed_cost,
                            'variable_cost'     => $infoTindakan->variable_cost ,
                            'total_cost'        => $infoTindakan->total_cost,
                            'laba'              => $infoTindakan->laba,
                            'harga_jual'        => $infoTindakan->harga_jual,
                            'jasa_medis'        => $infoTindakan->jasa_medis,
                            'pph_pr'            => 0.05,
                            'pph_rp'            => $pph,
                            'tarif'             => $infoTindakan->tarif,
                            'tarif_pembulatan'  => $infoTindakan->tarif_pembulatan,
                            'jumlah'            => $request->jumlah,
                            'total_tarif'       => $request->biaya_tindakan,
                            'user_id'           => Auth::user()->id
                        ]
                    )->id;

                    // simpan data total cost
                    $total_cost = LogTindakan::where('log_type', '=', 'Rekam Medis')->where('log_id', '=', $request->rekam_medis_id)->sum('total_tarif');
                    LogRekamMedis::where('id', '=', $request->rekam_medis_id)
                        ->update(
                            [
                                'total' => $total_cost
                            ]
                        );

                        if (!empty($request->tenaga_medis_id)) {
                            for ($i=0; $i < count($request->tenaga_medis_id); $i++) {
                                LogTindakanKaryawan::create(
                                    [
                                        'log_tindakan_id'   => $LogTindakanId,
                                        'karyawan_id'       => $request->tenaga_medis_id[$i],
                                        'sebagai'           => $request->sebagai[$i]
                                    ]
                                );
                            }
                        }
                }

                //Simpan Odontogram & Mukosa Mulut
                if (isset($request->diagnosa_id)) {
                    $posisiGigi     = $request->posisi_gigi;
                    $diagnosaId     = $request->diagnosa_id;
                    $terapiId       = $request->terapi_id;

                    DB::delete(
                        "DELETE FROM log_odontogram_detail
                    WHERE log_odontogram_id IN (
                        SELECT id FROM log_odontogram
                        WHERE log_type='Rekam Medis'
                        AND log_id=$request->rekam_medis_id
                    );
                    "
                    );

                    $logOdontogram = LogOdontogram::where('log_type', '=', 'Rekam Medis')
                        ->where('log_id', '=', $request->igd_id)
                        ->where('keterangan', '=', 'Odontogram')
                        ->first();

                    if ($logOdontogram == null) {
                        $logOdontogramId = LogOdontogram::create(
                            [
                                'log_type'      => 'Rekam Medis',
                                'log_table'     => 'log_rekam_medis',
                                'log_id'        => $request->rekam_medis_id,
                                'keterangan'    => 'Odontogram',  // Odontogram atau Mukosa
                                'user_id'       => Auth::user()->id,
                                'pasien_id'     => $request->pasien_id
                            ]
                        )->id;
                    } else {
                        $logOdontogramId = $logOdontogram->id;
                    }

                    for ($i = 0; $i < count($diagnosaId); $i++) {
                        if ($diagnosaId[$i] <> null) {
                            LogOdontogramDetail::create(
                                [
                                    'log_odontogram_id'     => $logOdontogramId,
                                    'posisi_gigi'           => $posisiGigi[$i],
                                    'diagnosa_id'           => $diagnosaId[$i],
                                    'tindakan_id'           => $terapiId[$i]
                                ]
                            );
                        }
                    }
                }

                // if (isset($request->keterangan_mukosa)) {
                //     $mukosaNomor        = $request->mukosa_nomor;
                //     $keteranganMukosa   = $request->keterangan_mukosa;

                //     $logMukosa = LogOdontogram::where('log_type', '=', 'IGD')
                //         ->where('log_id', '=', $request->igd_id)
                //         ->where('keterangan', '=', 'Mukosa')
                //         ->first();

                //     if ($logMukosa == null) {
                //         $logMukosaId = LogOdontogram::create(
                //             [
                //                 'log_type'      => 'IGD',
                //                 'log_table'     => 'log_igd',
                //                 'log_id'        => $request->igd_id,
                //                 'keterangan'    => 'Mukosa',                      //Odontogram atau Mukosa
                //                 'user_id'       => Auth::user()->id,
                //                 'pasien_id'     => $request->pasien_id
                //             ]
                //         )->id;
                //     } else {
                //         $logMukosaId = $logMukosa->id;
                //     }

                //     for ($i = 0; $i < count($keteranganMukosa); $i++) {
                //         if ($keteranganMukosa[$i] <> null) {
                //             LogOdontogramDetail::create(
                //                 [
                //                     'log_odontogram_id'             => $logMukosaId,
                //                     'posisi_gigi'                   => $mukosaNomor[$i],
                //                     'keterangan_odontogram_detail'  => $keteranganMukosa[$i]
                //                 ]
                //             );
                //         }
                //     }
                // }

                // // Simpan data Resep Obat
                // if (isset($request->id_obat)) {
                //     $idObat             = $request->id_obat;
                //     $namaObat           = $request->nama_obat;
                //     $dosisObat          = $request->dosis_obat;
                //     $jumlahObat         = $request->jumlah_obat;
                //     $caraPemberianObat  = $request->cara_pemberian_obat;
                //     $waktuPemberianObat = $request->waktu_pemberian_obat;
                //     $hargaJualObat      = $request->harga_obat;

                //     DB::delete(
                //         "DELETE FROM log_resep_detail
                //         WHERE log_resep_id IN (
                //             SELECT id FROM log_resep
                //             WHERE log_type='IGD'
                //             AND log_id=$request->igd_id
                //         );
                //         "
                //     );

                //     $logResep = LogResep::where('log_type', '=', 'IGD')
                //         ->where('log_id', '=', $request->igd_id)
                //         ->where('log_table', '=', 'log_igd')
                //         ->first('id');

                //     if (isset($request->spesialis_dokterid)) {
                //         $dokterId = $request->spesialis_dokterid;
                //     } else {
                //         $dokterId = LogIgd::where('log_pendaftaran_id', '=', $request->log_pendaftaran_id)->first()->dokter_id;
                //     }

                //     if ($logResep == null) {
                //         $logResep = LogResep::create(
                //             [
                //                 'log_type'      => 'IGD',
                //                 'log_table'     => 'log_igd',
                //                 'log_id'        => $request->igd_id,
                //                 'user_id'       => Auth::user()->id,
                //                 'dokter_id'     => $dokterId
                //             ]
                //         );

                //         $logFarmasi = LogFarmasi::where('log_pendaftaran_id', $request->log_pendaftaran_id)
                //             ->update(
                //                 ['log_resep_id' => $logResep->id]
                //             );

                //         // Insert Notification
                //         if (!$this->notificationService->checkNotification($logResep['log_type'], $logResep['log_id'])) {
                //             $logFarmasiId           = LogFarmasi::where('log_pendaftaran_id', $request->log_pendaftaran_id)->first();
                //             $dataToNotif            = new stdClass();
                //             $dataToNotif->log_type  = "Farmasi";
                //             $dataToNotif->log_id    = $logFarmasiId->id;
                //             $dataToNotif->log_table = 'log_farmasi';
                //             $dataToNotif->title     = "IGD #$request->igd_id";
                //             $dataToNotif->deskripsi = "Resep baru ditambahkan";
                //             $dataToNotif->url       = "/pendaftaran/$request->log_pendaftaran_id";

                //             $userFarmasi = User::where('users_groups_id', $this->notificationService::USER_GROUP_FARMASI)->get();

                //             foreach ($userFarmasi as $farmasi) {
                //                 $dataToNotif->to_id = $farmasi->id;

                //                 $this->notificationService->insert($dataToNotif);
                //             }
                //         }
                //     }

                //     $logFarmasi = LogFarmasi::where('log_pendaftaran_id', $request->log_pendaftaran_id)->value('id');
                //     DB::delete(
                //         "DELETE FROM log_farmasi_detail
                //         WHERE log_farmasi_id IN (
                //             SELECT id FROM log_farmasi
                //             WHERE id = '$logFarmasi'
                //         );
                //         "
                //     );
                //     for ($i=0; $i < count($idObat); $i++) {
                //         if ($idObat[$i]<>null) {
                //             if ($jumlahObat[$i] == 0) {
                //                 $response = [
                //                     'status' => false,
                //                     'message' => 'Jumlah obat tidak boleh sama dengan 0'
                //                 ];
                //                 return response()->json($response);
                //             }
                //             LogResepDetail::create(
                //                 [
                //                     'log_resep_id'     => $logResep->id,
                //                     'obat_id'          => $idObat[$i],
                //                     'dosis'            => $dosisObat[$i],
                //                     'jumlah'           => CustomHelpers::parseNumber($jumlahObat[$i]),
                //                     'cara_pemberian'   => $caraPemberianObat[$i],
                //                     'waktu_pemberian'  => $waktuPemberianObat[$i],
                //                     'harga_jual'       => CustomHelpers::parseNumber($hargaJualObat[$i]),
                //                     'nama_obat'        => $namaObat[$i]
                //                 ]
                //             );

                //             LogFarmasiDetail::create(
                //                 [
                //                     'log_farmasi_id'   => $logFarmasi,
                //                     'obat_id'          => $idObat[$i],
                //                     'dosis'            => $dosisObat[$i],
                //                     'jumlah'           => CustomHelpers::parseNumber($jumlahObat[$i]),
                //                     'cara_pemberian'   => $caraPemberianObat[$i],
                //                     'waktu_pemberian'  => $waktuPemberianObat[$i],
                //                     'harga_jual'       => CustomHelpers::parseNumber($hargaJualObat[$i]),
                //                     'nama_obat'        => $namaObat[$i]
                //                 ]
                //             );
                //         }
                //     }

                //     RiwayatPasien::where('log_pendaftaran_id', $request->log_pendaftaran_id)
                //         ->where('log_type', '=', 'Farmasi')
                //         ->update(
                //             [
                //                 'total_cost' => array_sum($request->harga_obat)
                //             ]
                //         );
                // }

                DB::commit();
                $response = array(
                    'status' => true,
                    'message' => 'Update data sukses.',
                    'note' => '',
                );
            } catch (\Exception $e) {
                DB::rollback();
                $response = array(
                    'status' => false,
                    'message' => 'Update data gagal.',
                    'note' => $e->getMessage(),
                );
            }
        }
        return response()->json($response);
    }

    public function destroy($id)
    {
        // Hapus data rekam medis
    }

    public function detailRekamMedis(string $id)
    {
        $data['logRekamMedis']  = LogRekamMedis::where('id', '=', $id)->firstOrFail();
        $masterForm             = file_get_contents(base_path("etc/forms/" . $data['logRekamMedis']->master_form . ".json"));
        $data['formRekamMedis'] = json_decode( $masterForm, true);
        $data['information']    = json_decode( $data['logRekamMedis']->information, true);
        $data['riwayatPasien']  = $data['logRekamMedis'];
        $data['finalisasi']     = $data['logRekamMedis'];
        return view('pages.formRekamMedis', $data);
    }

    public function detailKunjunganPasien(string $id)
    {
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

    public function kunjungan(Request $request)
    {
        return view('pages.dataKunjunganPasien');
    }

    public function kunjunganData(Request $request)
    {
        $tanggalAwal    = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggalAkhir   = date('Y-m-d', strtotime($request->tanggal_akhir));
        $pasienType     = $request->pasien_type;

        // $dataPendaftaranPasien = LogPendaftaran::whereDate('datetime', '>=', $tanggalAwal)
        //     ->whereDate('datetime', '<=', $tanggalAkhir)
        //     ->where(function ($query) use ($pasienType) {
        //         if ($pasienType != 'all') {
        //             $query->where('pasien_type', $pasienType);
        //         }
        //     })
        //     ->with('pasien:id,pasien_type,nomor_rm,nama')
        //     ->with('master_instalasi:id,nama');
        $dataPendaftaranPasien = LogPendaftaran::where(function ($query) use ($pasienType) {
                if ($pasienType != 'all') {
                    $query->where('pasien_type', $pasienType);
                }
            })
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
                    $resultList             = '<b><u>' . $dataPendaftaranPasien->master_instalasi->nama . '</u></b><br>';
                    foreach ($dataPendaftaranPasien->log_rekam_medis as $riwayatPasienList) {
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
                    // return  '<a class="btn btn-xs btn-round btn-success btn-trig"
                    //                 data-id="'              . $dataPendaftaranPasien->pasien->id . '"
                    //                 data-iddaftar= "'       . $dataPendaftaranPasien->id . '"
                    //                 data-nopendaftaran="'   . $dataPendaftaranPasien->nomor_pendaftaran . '"
                    //                 data-norm="'            . $dataPendaftaranPasien->pasien->nomor_rm . '"
                    //                 data-tglpendaftaran="'  . $dataPendaftaranPasien->created_at . '"
                    //                 data-tgllhr="'          . $dataPendaftaranPasien->pasien->tanggal_lahir . '"
                    //                 data-nama="'            . $dataPendaftaranPasien->pasien->nama . '"
                    //                 data-kelamin="'         . $dataPendaftaranPasien->pasien->kelamin . '"
                    //                 data-nikah="'           . $dataPendaftaranPasien->pasien->status_pernikahan . '"
                    //                 data-telp="'            . $dataPendaftaranPasien->pasien->telp . '"
                    //                 data-alamat="'          . $dataPendaftaranPasien->pasien->alamat . '"
                    //                 data-kelurahan="'       . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? '' : $dataPendaftaranPasien->pasien->kelurahan_nama) . '"
                    //                 data-kecamatan="'       . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? '' : $dataPendaftaranPasien->pasien->kecamatan_nama) . '"
                    //                 data-kota="'            . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? '' : $dataPendaftaranPasien->pasien->kota_nama) . '"
                    //                 data-provinsi="'        . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? '' : $dataPendaftaranPasien->pasien->provinsi_nama) . '"
                    //                 data-type="'            . $dataPendaftaranPasien->pasien_type . '"
                    //                 data-instalasi="'       . strtolower($dataPendaftaranPasien->master_instalasi->nama) . '"
                    //                 >
                    //             <i class="la flaticon-search-2"></i>
                    //         </a>';
                    return  '<a class="btn btn-xs btn-round btn-success btn-trig" data-iddaftar= "' . $dataPendaftaranPasien->id . '">
                                <i class="la flaticon-search-2"></i>
                            </a>
                            <a class="btn btn-xs btn-round btn-info" href= "' . url('/logRekamMedis/' . $dataPendaftaranPasien->id ) . '" target="_self">
                                <i class="fas fa-paper-plane"></i>
                            </a>';
                }
            )
            ->addColumn(
                'nomor_rm',
                function ($dataPendaftaranPasien) {
                    return $dataPendaftaranPasien->pasien->nomor_rm;
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action', 'instalasi'])
            ->make(true);
    }

}
