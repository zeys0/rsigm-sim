<?php

namespace App\Services;

use App\Condition;
use App\LogResep;
use App\LogFarmasi;
use App\LogKlinikIntegrasi;
use App\LogRekamMedis;
use App\MasterUnit;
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

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Helpers\CustomHelpers;
use App\Karyawan;
use App\Location;
use App\LogIcd10;
use App\LogIcd9;
use App\LogPendaftaran;
use App\Repositories\ConditionRepository;
use App\Repositories\LogPendaftaranRepository;
use App\Repositories\SatuSehatRepository;
use App\Services\SatuSehatService;
use App\SatuSehat;
use Carbon\Carbon;
use Ramsey\Uuid\Uuid;
use Exception;

class KlinikIntegrasiService
{
    protected $riwayatPasienRepository;
    protected $logKlinikIntegrasiRepository;
    protected $notificationService;
    protected $odontogramService;
    protected $logTindakanRepository;
    protected $icdRepository;
    protected $logKontrolService;
    protected $resepService;
    protected $conditionRepository;
    protected $logPendaftaranRepository;
    protected $satuSehatRepository;
    protected $satuSehatService;

    public function __construct(
        RiwayatPasienRepository $riwayatPasienRepository,
        LogKlinikIntegrasiRepository $logKlinikIntegrasiRepository,
        LogTindakanRepository $logTindakanRepository,
        NotificationService $notificationService,
        OdontogramService $odontogramService,
        IcdRepository $icdRepository,
        LogKontrolService $logKontrolService,
        ResepService $resepService,
        ConditionRepository $conditionRepository,
        LogPendaftaranRepository $logPendaftaranRepository,
        SatuSehatRepository $satuSehatRepository,
        SatuSehatService $satuSehatService
    )
    {
        $this->riwayatPasienRepository = $riwayatPasienRepository;
        $this->logKlinikIntegrasiRepository = $logKlinikIntegrasiRepository;
        $this->logTindakanRepository = $logTindakanRepository;
        $this->notificationService = $notificationService;
        $this->odontogramService = $odontogramService;
        $this->icdRepository = $icdRepository;
        $this->logKontrolService = $logKontrolService;
        $this->resepService = $resepService;
        $this->conditionRepository = $conditionRepository;
        $this->logPendaftaranRepository = $logPendaftaranRepository;
        $this->satuSehatRepository = $satuSehatRepository;
        $this->satuSehatService = $satuSehatService;
    }

    /**
     * @param int $pendaftaranId
     * @param int $userId
     * @param int $pasienId
     */
    public function createKlinikIntegrasi(int $pendaftaranId, int $userId, int $pasienId, int $unitId, $mahasiswaId, $supervisorId)
    {
        $unit = MasterUnit::find($unitId);

        $rekamMedis = LogRekamMedis::create([
            'log_pendaftaran_id' => $pendaftaranId,
            'tipe'               => LogType::KLINIK_INTEGRASI,
            'master_form'        => $unit ? $unit->master_form : null,
            'tanggal_mulai'      => date('Y-m-d H:i:s'),
            'instalasi_id'       => 4,
            'unit_id'            => $unitId,
            'dokter_id'          => $supervisorId,
            'pasien_id'          => $pasienId,
            'information'        => '[]',
            'status'             => StatusTransaksi::READY,
            'user_id'            => $userId,
            'sort'               => 0,
        ]);

        return $this->riwayatPasienRepository->create(
            $pendaftaranId,
            $unitId,
            $pasienId,
            '',
            LogType::KLINIK_INTEGRASI,
            'log_rekam_medis',
            $rekamMedis->id,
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

        $rekamMedisId = DB::table('log_rekam_medis')
            ->where('referensi_id', $spesialisId)
            ->where('referensi_tabel', 'log_klinik_integrasi')
            ->value('id');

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
                    $location = Location::where('name', 'Instalasi Klinik Integrasi')->first();
                    if ($location==null) {
                        throw new Exception("Data Location tidak ditemukan");
                    }
                    $idLokasi = $location->reference_id;
                    $namaLokasi = $location->name;
                    $uuid = Uuid::uuid4()->toString();
                    $waktuDatang = Carbon::now()->toIso8601String();
                    $tanggalKunjungan = Carbon::now()->isoFormat('dddd, D MMMM Y');
                    $nakes_id = ($logPendaftaran->instalasi_id == "4") ? $request->supervisor_id : $request->dokter_id;
                    $nakes = Karyawan::where('id', $nakes_id)->first();
                    if ($nakes==null) {
                        throw new Exception("Data Nakes tidak ditemukan");
                    }
                    if ($nakes->nik==null) {
                        throw new Exception("Data NIK Nakes masih kosong");
                    }
                    $namaNakes = $nakes->name;
                    $ktpNakes = $nakes->nik;
                    $updateLogPendaftaran = $logPendaftaranRepository->updateUuid($logPendaftaran->id, $uuid);
                    if($updateLogPendaftaran){
                        $this->satuSehatRepository->createLogSatuSehat($uuid,$namaNakes,$ktpNakes,$logPendaftaran->pasien->nama,$logPendaftaran->pasien->ktp,$waktuDatang,$idLokasi,$namaLokasi,$tanggalKunjungan);
                    }
                }
                $logPendaftaran = LogPendaftaran::where('id', $request->log_pendaftaran_id)->first();
                $logSatuSehat = SatuSehat::where('uuid', $logPendaftaran->uuid_satusehat)->first();

                // create composition
                $this->satuSehatService->createComposition($request->log_pendaftaran_id);
                // create observation
                $this->satuSehatService->createObservation($request->log_pendaftaran_id);
                // create procedure
                $this->satuSehatService->createProcedure($request);

                Condition::where('log_satusehat_id', $logSatuSehat->id)->delete();
                if(isset($request->icd10id)){
                    $conditionRepository->createCondition($request);
                }
            }

            $this->logKlinikIntegrasiRepository->update(
                $spesialisId,
                json_encode($information),
                $request->supervisor_id,
                isset($request->finalize) ? ($request->finalize == 1 ? StatusTransaksi::DONE : StatusTransaksi::READY ) : StatusTransaksi::READY
            );

            if (isset($request->finalize)) {
                if ($request->finalize=='1') {
                    if (empty($request->nama_obat)) {
                        DB::update(
                            "UPDATE riwayat_pasien SET log_status='Done'
                            WHERE log_type='Farmasi' AND log_table='log_farmasi' AND log_pendaftaran_id=$log_pendaftaran_id;"
                        );
                    }

                    DB::update(
                        "UPDATE riwayat_pasien SET log_status='Done'
                        WHERE log_type='Klinik Integrasi' AND log_table='log_rekam_medis' AND log_id={$rekamMedisId};"
                    );
                } else {
                    if (empty($request->nama_obat)) {
                        DB::update(
                            "UPDATE riwayat_pasien SET log_status='Ready'
                            WHERE log_type='Farmasi' AND log_table='log_farmasi' AND log_pendaftaran_id=$log_pendaftaran_id;"
                        );
                    }

                    DB::update(
                        "UPDATE riwayat_pasien SET log_status='Ready'
                        WHERE log_type='Klinik Integrasi' AND log_table='log_rekam_medis' AND log_id={$rekamMedisId};"
                    );
                }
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
                $logTindakanRepository->simpanTindakan($request, 'Klinik Integrasi', 'log_rekam_medis', $rekamMedisId);
            }

            // Odontogram
            $resultOdontogram = $this->odontogramService->save($request, 'Klinik Integrasi', 'log_rekam_medis', $rekamMedisId);

            // Simpan data Bahan
            if (isset($request->id_bahan)) {
                $idBahan        = $request->id_bahan;
                $namaBahan      = $request->nama_bahan;
                $kodeBahan      = $request->kode_bahan;
                $hargaBeliBahan = $request->harga_beli_bahan;
                $hargaPokokBahan= $request->harga_pokok_bahan;
                $hargaJualBahan = $request->harga_jual_bahan;
                $jumlahBahan    = $request->jumlah_bahan;

                LogBahan::destroy(LogBahan::where('log_id', '=', $rekamMedisId)->pluck('id'));

                if (isset($request->spesialis_dokterid)) {
                    $dokterId = $request->spesialis_dokterid;
                } else {
                    $dokterId = LogKlinikIntegrasi::where('log_pendaftaran_id', '=', $log_pendaftaran_id)->first()->supervisor_id;
                }

                for ($i=0; $i < count($idBahan); $i++) {
                        LogBahan::create(
                            [
                                'log_type'      => 'Klinik Integrasi',
                                'log_table'     => 'log_rekam_medis',
                                'log_id'        => $rekamMedisId,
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
            $this->resepService->createLogResep($log_pendaftaran_id, 'Klinik Integrasi', 'log_rekam_medis', $rekamMedisId, $request);

            // ada atau tadak dihapus dulu, kendala awalnya ada tapi dihapus semua maka jika hapus ada di dalam kondisi maka tetap tidak ada action hapusnya
            LogIcd9::where('log_pendaftaran_id', $request->log_pendaftaran_id)->delete();
            LogIcd10::where('log_pendaftaran_id', $request->log_pendaftaran_id)->delete();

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
