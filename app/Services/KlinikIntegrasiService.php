<?php

namespace App\Services;

use App\Condition;
use App\LogResep;
use App\LogFarmasi;
use App\LogKlinikIntegrasi;
use App\LogResepDetail;
use App\LogBahan;
use App\LogFarmasiDetail;
use App\RiwayatPasien;

use App\Models\LogType;
use App\Models\StatusTransaksi;

use App\Repositories\LogKlinikIntegrasiRepository;
use App\Repositories\RiwayatPasienRepository;
use App\Repositories\LogTindakanRepository;
use App\Repositories\IcdRepository;

use App\Services\ResepService;
use App\Services\OdontogramService;

use App\Repositories\ConditionRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Helpers\CustomHelpers;
use App\Karyawan;
use App\Location;
use App\LogPendaftaran;
use App\Pasien;
use App\Repositories\LogPendaftaranRepository;
use App\Repositories\SatuSehatRepository;
use App\SatuSehat;
use Carbon\Carbon;
use Ramsey\Uuid\Uuid;

class KlinikIntegrasiService
{
    protected $riwayatPasienRepository;
    protected $logKlinikIntegrasiRepository;
    protected $notificationService;
    protected $odontogramService;
    protected $logTindakanRepository;
    protected $icdRepository;
    protected $logKontrolService;
    protected $conditionRepository;
    protected $resepService;
    protected $logPendaftaranRepository;
    protected $satuSehatRepository;


    public function __construct(
        RiwayatPasienRepository $riwayatPasienRepository,
        LogKlinikIntegrasiRepository $logKlinikIntegrasiRepository,
        LogTindakanRepository $logTindakanRepository,
        NotificationService $notificationService,
        OdontogramService $odontogramService,
        IcdRepository $icdRepository,
        LogKontrolService $logKontrolService,
        ConditionRepository $conditionRepository,
        ResepService $resepService,
        LogPendaftaranRepository $logPendaftaranRepository,
        SatuSehatRepository $satuSehatRepository

    )
    {
        $this->riwayatPasienRepository = $riwayatPasienRepository;
        $this->logKlinikIntegrasiRepository = $logKlinikIntegrasiRepository;
        $this->logTindakanRepository = $logTindakanRepository;
        $this->notificationService = $notificationService;
        $this->odontogramService = $odontogramService;
        $this->icdRepository = $icdRepository;
        $this->logKontrolService = $logKontrolService;
        $this->conditionRepository = $conditionRepository;
        $this->resepService = $resepService;
        $this->logPendaftaranRepository = $logPendaftaranRepository;
        $this->satuSehatRepository = $satuSehatRepository;

    }

    /**
     * @param int $pendaftaranId
     * @param int $userId
     * @param int $pasienId
     */
    public function createKlinikIntegrasi(int $pendaftaranId, int $userId, int $pasienId, int $unitId, $mahasiswaId, $supervisorId)
    {
        $logId = LogKlinikIntegrasi::create(
            [
                'log_pendaftaran_id' => $pendaftaranId,
                'unit_id'  => $unitId,
                'tanggal' => date('Y-m-d H:i:s'),
                'user_id' => $userId,
                'mahasiswa_id' => $mahasiswaId,
                'supervisor_id' => $supervisorId,
                'pasien_id' => $pasienId,
                'ok1' => StatusTransaksi::READY,
                'tanggal_ok1' => NULL,
                'ok2' => StatusTransaksi::READY,
                'tanggal_ok2' => NULL,
                'information' => '[]',
                'status' => StatusTransaksi::READY,
            ]
        )->id;

        return $this->riwayatPasienRepository->create(
            $pendaftaranId,
            $unitId,
            $pasienId,
            '',
            LogType::KLINIK_INTEGRASI,
            'log_klinik_integrasi',
            $logId,
            ''
        );
    }

    /**
     * Update data log Spesialis.
     *
     * @param \Illuminate\Http\Request $request
     */
    public function update(Request $request)
    {
        $spesialisId = $request->spesialis_id;
        $information = array_filter($request->all());
        $log_pendaftaran_id = $request->log_pendaftaran_id;
        unset($information['_token']);
        unset($information['_method']);
        unset($information['spesialis_id']);
        DB::beginTransaction();

        try {

            //simpan condition satu sehat
            if(isset($request->clinical_status) && isset($request->category)){
                if(empty($request->clinical_status) || empty($request->category)){
                    $response   = array(
                        'status'        => false,
                        'message'       => 'Mohon, Isikan Data Satu Sehat terlebih dahulu',
                    );
                    return response()->json($response);
                }
                $conditionRepository = new ConditionRepository;
                $logPendaftaranRepository = new LogPendaftaranRepository;
                $logPendaftaran = LogPendaftaran::where('id', $request->log_pendaftaran_id)->first();
                if($logPendaftaran->uuid_satusehat == null){
                    $pasien = Pasien::where('id', $logPendaftaran->pasien_id)->first();
                    $location = Location::where('name', 'Instalasi Klinik Integrasi')->get(['name', 'reference_id']);
                    $idLokasi = $location[0]->reference_id;
                    $namaLokasi = $location[0]->name;
                    $uuid = Uuid::uuid4()->toString();
                    $waktuDatang = Carbon::now()->toIso8601String();
                    $tanggalKunjungan = Carbon::now()->isoFormat('dddd, D MMMM Y');

                    $info  = json_decode($logPendaftaran->information);
                    $nakes_id = ($logPendaftaran->instalasi_id == "4") ? $info->supervisor_id : $request->dokter_id;
                    $nakes = Karyawan::where('id', $nakes_id)->first();
                    $namaNakes = $nakes->name;
                    $ktpNakes = $nakes->nik;
                    $updateLogPendaftaran = $logPendaftaranRepository->updateUuid($logPendaftaran->id, $uuid);
                    if($updateLogPendaftaran){
                        $this->satuSehatRepository->createLogSatuSehat($uuid,$namaNakes,$ktpNakes,$pasien->nama,$pasien->ktp,$waktuDatang,$idLokasi,$namaLokasi,$tanggalKunjungan);
                    }
                }
                $logPendaftaran = LogPendaftaran::where('id', $logPendaftaran->id)->first();
                $logSatuSehat = SatuSehat::where('uuid', $logPendaftaran->uuid_satusehat)->first();
                $condition = Condition::where('log_satusehat_id', $logSatuSehat->id)->first();
                if($condition){
                    $conditionRepository->updateCondition($request);
                }else{
                    $conditionRepository->createCondition($request);
                }

            }

            $this->logKlinikIntegrasiRepository->update(
                $spesialisId,
                json_encode($information),
                $request->supervisor_id,
                isset($request->finalize) ? StatusTransaksi::DONE : StatusTransaksi::READY
            );

            if (isset($request->finalize)) {
                if (empty($request->nama_obat)) {
                    DB::update(
                        "UPDATE riwayat_pasien SET log_status='Done'
                        WHERE log_type='Farmasi' AND log_table='log_farmasi' AND log_pendaftaran_id=$log_pendaftaran_id;"
                    );
                }

                DB::update(
                    "UPDATE riwayat_pasien SET log_status='Done'
                    WHERE log_type='Klinik Integrasi' AND log_table='log_klinik_integrasi' AND log_id=$spesialisId;"
                );
            }

            // Simpan Tindakan
            if (isset($request->tindakan_id) && $request->biaya_tindakan>0) {
                if (empty($request->tenaga_medis_id) || empty($request->sebagai)) {
                    $response   = array(
                        'status'        => false,
                        'message'       => 'Mohon, masukan nama atau status tenaga medis',
                    );
                    return response()->json($response);
                }
                $logTindakanRepository = new LogTindakanRepository;
                $logTindakanRepository->simpanTindakan($request, 'Klinik Integrasi', 'log_klinik_integrasi', $request->spesialis_id);
            }




            // Odontogram
            $resultOdontogram = $this->odontogramService->save($request, 'Klinik Integrasi', 'log_klinik_integrasi', $request->spesialis_id);

            // Simpan data Bahan
            if (isset($request->id_bahan)) {
                $idBahan        = $request->id_bahan;
                $namaBahan      = $request->nama_bahan;
                $kodeBahan      = $request->kode_bahan;
                $hargaBeliBahan = $request->harga_beli_bahan;
                $hargaPokokBahan= $request->harga_pokok_bahan;
                $hargaJualBahan = $request->harga_jual_bahan;
                $jumlahBahan    = $request->jumlah_bahan;

                LogBahan::destroy(LogBahan::where('log_id', '=', $spesialisId)->pluck('id'));

                if (isset($request->spesialis_dokterid)) {
                    $dokterId = $request->spesialis_dokterid;
                } else {
                    $dokterId = LogKlinikIntegrasi::where('log_pendaftaran_id', '=', $log_pendaftaran_id)->first()->supervisor_id;
                }

                for ($i=0; $i < count($idBahan); $i++) {
                        LogBahan::create(
                            [
                                'log_type'      => 'Klinik Integrasi',
                                'log_table'     => 'log_klinik_integrasi',
                                'log_id'        => $spesialisId,
                                'user_id'       => Auth::user()->id,
                                'dokter_id'     => $dokterId,
                                'kode_bahan'    => $kodeBahan[$i],
                                'nama_bahan'    => $namaBahan[$i],
                                'harga_beli'    => CustomHelpers::parseNumber($hargaBeliBahan[$i]),
                                'harga_pokok'   => CustomHelpers::parseNumber($hargaPokokBahan[$i]),
                                'harga_jual'    => CustomHelpers::parseNumber($hargaJualBahan[$i]),
                                'jumlah_bahan'  => CustomHelpers::parseNumber($jumlahBahan[$i]),
                            ]
                        );
                }
            }

            // Simpan data Resep Obat
            if (isset($request->id_obat)) {
                $idObat             = $request->id_obat;
                $namaObat           = $request->nama_obat;
                $dosisObat          = $request->dosis_obat;
                $jumlahObat         = $request->jumlah_obat;
                $caraPemberianObat  = $request->cara_pemberian_obat;
                $waktuPemberianObat = $request->waktu_pemberian_obat;
                $hargaJualObat      = $request->harga_obat;

                if (isset($request->spesialis_dokterid)) {
                    $dokterId = $request->spesialis_dokterid;
                } else {
                    $dokterId = LogKlinikIntegrasi::where('log_pendaftaran_id', '=', $log_pendaftaran_id)->first()->supervisor_id;
                }

                if ($dokterId==null) {
                    throw new \Exception('Supervisor atau Dokter harus diisi!', 1);
                }

                DB::delete(
                    "DELETE FROM log_resep_detail
                    WHERE log_resep_id IN (
                        SELECT id FROM log_resep
                        WHERE log_type='Klinik Integrasi'
                        AND log_id=$spesialisId
                    );
                    "
                );

                $logResep = LogResep::where('log_type', '=', 'Klinik Integrasi')
                    ->where('log_id', '=', $spesialisId)
                    ->where('log_table', '=', 'log_klinik_integrasi')
                    ->first('id');


                if ($logResep == null) {
                    $logResep = LogResep::create(
                        [
                            'log_type'      => 'Klinik Integrasi',
                            'log_table'     => 'log_klinik_integrasi',
                            'log_id'        => $spesialisId,
                            'user_id'       => Auth::user()->id,
                            'dokter_id'     => $dokterId
                        ]
                    );

                    $logFarmasi = LogFarmasi::where('log_pendaftaran_id', $log_pendaftaran_id)
                        ->update(
                            ['log_resep_id' => $logResep->id]
                        );

                    // Insert Notification
                    if (!$this->notificationService->checkNotification($logResep['log_type'], $logResep['log_id'])) {
                        $logFarmasiId = LogFarmasi::where('log_pendaftaran_id', $log_pendaftaran_id)->first();
                        $dataToNotif = new stdClass();
                        $dataToNotif->log_type = "Farmasi";
                        $dataToNotif->log_id = $logFarmasiId->id;
                        $dataToNotif->log_table = 'log_farmasi';
                        $dataToNotif->title = "Klinik Integrasi #$spesialisId";
                        $dataToNotif->deskripsi = "Resep baru ditambahkan";
                        $dataToNotif->url = "/pendaftaran/$log_pendaftaran_id";

                        $userFarmasi = User::where('users_groups_id', $this->notificationService::USER_GROUP_FARMASI)->get();

                        foreach ($userFarmasi as $farmasi) {
                            $dataToNotif->to_id = $farmasi->id;

                            $this->notificationService->insert($dataToNotif);
                        }
                    }
                }

                $logFarmasi = LogFarmasi::where('log_pendaftaran_id', $log_pendaftaran_id)->value('id');
                DB::delete(
                    "DELETE FROM log_farmasi_detail
                    WHERE log_farmasi_id IN (
                        SELECT id FROM log_farmasi
                        WHERE id = '$logFarmasi'
                    );
                    "
                );
                for ($i=0; $i < count($idObat); $i++) {
                    if ($idObat[$i]<>null) {
                        LogResepDetail::create(
                            [
                                'log_resep_id'     => $logResep->id,
                                'obat_id'          => $idObat[$i],
                                'dosis'            => $dosisObat[$i],
                                'jumlah'           => CustomHelpers::parseNumber($jumlahObat[$i]),
                                'cara_pemberian'   => $caraPemberianObat[$i],
                                'waktu_pemberian'  => $waktuPemberianObat[$i],
                                'harga_jual'       => CustomHelpers::parseNumber($hargaJualObat[$i]),
                                'nama_obat'        => $namaObat[$i]
                            ]
                        );

                        LogFarmasiDetail::create(
                            [
                                'log_farmasi_id'   => $logFarmasi,
                                'obat_id'          => $idObat[$i],
                                'dosis'            => $dosisObat[$i],
                                'jumlah'           => CustomHelpers::parseNumber($jumlahObat[$i]),
                                'cara_pemberian'   => $caraPemberianObat[$i],
                                'waktu_pemberian'  => $waktuPemberianObat[$i],
                                'harga_jual'       => CustomHelpers::parseNumber($hargaJualObat[$i]),
                                'nama_obat'        => $namaObat[$i]
                            ]
                        );
                    }
                }

                RiwayatPasien::where('log_pendaftaran_id', $request->log_pendaftaran_id)
                    ->where('log_type', '=', 'Farmasi')
                    ->update(
                        [
                            'total_cost' => array_sum($request->harga_obat)
                        ]
                    );
            }
            $this->resepService->createLogResep($log_pendaftaran_id, 'Klinik Integrasi', 'log_klinik_integrasi', $request->spesialis_id, $request);

            if (isset($request->icd9id) || isset($request->icd10id)) {
                $this->icdRepository->saveLogIcd($request);
            }

            if (isset($request->tanggal_kontrol) && isset($request->jam_kontrol) && isset($request->keterangan_kontrol)) {
                $request->request->add(['dokter_id' => $request->supervisor_id]);
                $logKontrol = $this->logKontrolService->save(
                    $request,
                    'Klinik Integrasi',
                    'log_klinik_integrasi',
                    $spesialisId,
                    $log_pendaftaran_id
                );
            }

            DB::commit();
            $response   = array(
                'status'        => true,
                'message'       => 'Simpan Data Sukses',
            );
        } catch (\Exception $e) {
            DB::rollback();
            $response   = array(
                'status'        => false,
                // 'message'       => 'Simpan Data Gagal',
                'message'       => $e->getMessage(),
            );
        }
        return response()->json($response);
    }

    public function deleteResep(Request $request)
    {
        $pendaftaran_id = $request->pendaftaran_id;
        $farmasi = LogFarmasi::where('log_pendaftaran_id', $pendaftaran_id)->first();
        $resep = LogResep::find($farmasi->log_resep_id);
        $farmasiDetail = LogFarmasiDetail::where(
            [
                'id' => $request->id,
                'log_farmasi_id' => $farmasi->id,
            ]
        )->first();
        DB::beginTransaction();
        try {
            $riwayatPasien = RiwayatPasien::where('log_pendaftaran_id', $pendaftaran_id)
                ->where('log_type', '=', 'Farmasi')
                ->first();
            $riwayatPasien->update(
                [
                    'total_cost' => $riwayatPasien->total_cost - $farmasiDetail->harga_jual,
                ]
            );
            LogResepDetail::where(
                [
                    'id' => $request->id,
                    'log_resep_id' => $resep->id,
                ]
            )->delete();
            $farmasiDetail->delete();

            if ($resep->resep_detail->count() == 0) {
                $resep->delete();
                $farmasi->update(
                    [
                        'log_resep_id' => 0
                    ]
                );
            }


            DB::commit();
            $response   = array(
                'status'        => true,
                'message'       => 'Hapus Data Sukses',
            );
        } catch (\Exception $e) {
            DB::rollback();
            $response   = array(
                'status'        => false,
                'message'       => $e->getMessage(),
            );
        }

        return response()->json($response);
    }

    public function validate($request)
    {
        // Masukan role yang tidak bisa update persetujuan
        $notAllowed = ["Mahasiswa"];
        $information = array_filter($request->all());
        if (in_array(Auth()->user()->tipe, $notAllowed)) {
            if (
                isset($information['persetujuan_klinik_integrasi_tidak_setuju']) ||
                isset($information['persetujuan_klinik_integrasi_ok1']) ||
                isset($information['persetujuan_klinik_integrasi_ok2'])
            ) {
                return false;
            }
        }
        return true;
    }

    public function validateRequestPersetujuan($request)
    {
        // Masukan role yang tidak bisa update persetujuan
        $notAllowed = ["Mahasiswa"];
        $oldData = $this->logKlinikIntegrasiRepository->get($request->spesialis_id);
        $oldData = json_decode($oldData->information);
        if (in_array(Auth()->user()->tipe, $notAllowed)) {
            if (isset($oldData->persetujuan_klinik_integrasi_tidak_setuju)) {
                $request['persetujuan_klinik_integrasi_tidak_setuju'] = $oldData->persetujuan_klinik_integrasi_tidak_setuju;
            }
            if (isset($oldData->persetujuan_klinik_integrasi_ok1)) {
                $request['persetujuan_klinik_integrasi_ok1'] = $oldData->persetujuan_klinik_integrasi_ok1;
            }
            if (isset($oldData->persetujuan_klinik_integrasi_ok2)) {
                $request['persetujuan_klinik_integrasi_ok2'] = $oldData->persetujuan_klinik_integrasi_ok2;
            }
        }
        return $request;
    }

}
