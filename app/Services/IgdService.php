<?php

namespace App\Services;

use App\Models\LogType;
use App\Models\StatusTransaksi;

use App\Repositories\LogIgdRepository;
use App\Repositories\RiwayatPasienRepository;
use App\Repositories\LogTindakanRepository;

use App\Services\ResepService;

use App\LogOdontogram;
use App\LogOdontogramDetail;
use App\LogFarmasi;
use App\LogFarmasiDetail;
use App\LogRekamMedis;
use App\RiwayatPasien;
use App\LogResep;
use App\LogResepDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class IgdService
{
    protected $riwayatPasienRepository;
    protected $logIgdRepository;
    protected $notificationService;
    protected $resepService;

    public function __construct(
        RiwayatPasienRepository $riwayatPasienRepository,
        LogIgdRepository $logIgdRepository,
        NotificationService $notificationService,
        LogTindakanRepository $logTindakanRepository,
        ResepService $resepService)
    {
        $this->riwayatPasienRepository = $riwayatPasienRepository;
        $this->logIgdRepository = $logIgdRepository;
        $this->notificationService = $notificationService;
        $this->resepService = $resepService;
    }

    public function createLogIgd(int $pendaftaranId, String $igdType, int $userId, int $pasienId, ?string $keluhan, ?int $unitId)
    {
        $rekamMedis = LogRekamMedis::create([
            'log_pendaftaran_id' => $pendaftaranId,
            'tipe'               => 'IGD - ' . $this->igdType($igdType),
            'master_form'        => $this->igdFormType($igdType),
            'tanggal_mulai'      => date('Y-m-d H:i:s'),
            'instalasi_id'       => 1,
            'unit_id'            => $unitId,
            'pasien_id'          => $pasienId,
            'keluhan_utama'      => $keluhan,
            'information'        => json_encode([]),
            'status'             => StatusTransaksi::READY,
            'user_id'            => $userId,
            'sort'               => 0,
        ]);

        return $this->riwayatPasienRepository->create(
            $pendaftaranId,
            $unitId,
            $pasienId,
            '',
            LogType::IGD,
            'log_rekam_medis',
            $rekamMedis->id,
            ''
        );
    }

    public function update(Request $request)
    {

        $information = array_filter($request->all());
        $log_pendaftaran_id = $request->log_pendaftaran_id;
        unset($information['_token']);
        unset($information['_method']);
        unset($information['igd_id']);
        unset($information['keluhan_utama']);

        $rekamMedisId = DB::table('log_rekam_medis')
            ->where('referensi_id', $request->igd_id)
            ->where('referensi_tabel', 'log_igd')
            ->value('id');

        DB::beginTransaction();
        try {
            if (isset($request->created_at)) {
                if (!isset($request->dokter_id) || $request->dokter_id == null) {
                    $response = [
                        'status' => false,
                        'message' => 'Pastikan saudara telah memilih dokter'
                    ];
                    return response()->json($response);
                }
            }
            $this->logIgdRepository->update(
                $request->igd_id,
                json_encode($information),
                $request->dokter_id,
                $request->keluhan_utama,
                isset($request->finalize) ? ($request->finalize == 1 ? StatusTransaksi::DONE : StatusTransaksi::READY ) : StatusTransaksi::READY
            );

            $validasiFarmasi = RiwayatPasien::where('log_pendaftaran_id', $request->log_pendaftaran_id)->count();

            if (isset($request->finalize)) {
                if ($request->finalize=='1') {
                    if ($validasiFarmasi == 4 ) {
                        RiwayatPasien::where('log_pendaftaran_id', $request->log_pendaftaran_id)
                            ->where('log_type', 'Farmasi')->update(
                                [
                                    'log_status' => 'Done'
                                ]
                            );
                    }

                    DB::update(
                        "UPDATE riwayat_pasien SET log_status='Done'
                        WHERE log_type='IGD' AND log_table='log_rekam_medis' AND log_id={$rekamMedisId};"
                    );
                } else {
                    DB::update(
                        "UPDATE riwayat_pasien SET log_status='Ready'
                        WHERE log_type='Farmasi' AND log_table='log_farmasi' AND log_pendaftaran_id=$request->log_pendaftaran_id;"
                    );

                    DB::update(
                        "UPDATE riwayat_pasien SET log_status='Ready'
                        WHERE log_type='IGD' AND log_table='log_rekam_medis' AND log_id={$rekamMedisId};"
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
                $logTindakanRepository->simpanTindakan($request, 'IGD', 'log_rekam_medis', $rekamMedisId);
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
                    WHERE log_type='IGD'
                    AND log_id={$rekamMedisId}
                );
                "
                );

                $logOdontogram = LogOdontogram::where('log_type', '=', 'IGD')
                    ->where('log_id', '=', $rekamMedisId)
                    ->where('keterangan', '=', 'Odontogram')
                    ->first();

                if ($logOdontogram == null) {
                    $logOdontogramId = LogOdontogram::create(
                        [
                            'log_type'      => 'IGD',
                            'log_table'     => 'log_rekam_medis',
                            'log_id'        => $rekamMedisId,
                            'keterangan'    => 'Odontogram',                      //Odontogram atau Mukosa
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

            if (isset($request->keterangan_mukosa)) {
                $mukosaNomor        = $request->mukosa_nomor;
                $keteranganMukosa   = $request->keterangan_mukosa;

                $logMukosa = LogOdontogram::where('log_type', '=', 'IGD')
                    ->where('log_id', '=', $rekamMedisId)
                    ->where('keterangan', '=', 'Mukosa')
                    ->first();

                if ($logMukosa == null) {
                    $logMukosaId = LogOdontogram::create(
                        [
                            'log_type'      => 'IGD',
                            'log_table'     => 'log_rekam_medis',
                            'log_id'        => $rekamMedisId,
                            'keterangan'    => 'Mukosa',                      //Odontogram atau Mukosa
                            'user_id'       => Auth::user()->id,
                            'pasien_id'     => $request->pasien_id
                        ]
                    )->id;
                } else {
                    $logMukosaId = $logMukosa->id;
                }

                for ($i = 0; $i < count($keteranganMukosa); $i++) {
                    if ($keteranganMukosa[$i] <> null) {
                        LogOdontogramDetail::create(
                            [
                                'log_odontogram_id'             => $logMukosaId,
                                'posisi_gigi'                   => $mukosaNomor[$i],
                                'keterangan_odontogram_detail'  => $keteranganMukosa[$i]
                            ]
                        );
                    }
                }
            }

            // Simpan data Resep Obat
            $this->resepService->createLogResep($log_pendaftaran_id, 'IGD', 'log_rekam_medis', $rekamMedisId, $request);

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

    private function igdFormType(String $igdType)
    {
        switch ($igdType) {
            case 7:
                return 'IGD-Dental-3';
            case 18:
                return 'IGD-Umum-3';
        }
    }

    private function igdType(String $igdType)
    {
        switch ($igdType) {
            case 7:
                return 'Dental';
            case 18:
                return 'Umum';
        }
    }
}
