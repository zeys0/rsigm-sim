<?php

namespace App\Services;

use App\Helpers\CustomHelpers;
use App\Models\StatusTransaksi;

use App\LogResep;
use App\LogFarmasi;
use App\LogSpesialis;
use App\LogOdontogram;
use App\LogResepDetail;
use App\LogBahan;
use App\LogFarmasiDetail;
use App\LogOdontogramDetail;
use App\RiwayatPasien;
use App\User;

use App\Repositories\LogSpesialisRepository;
use App\Repositories\LogTindakanRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;

use App\Services\OdontogramService;

class SpesialisService
{
    protected $logSpesialisRepository;
    protected $logTindakanRepository;
    protected $notificationService;
    protected $odontogramService;

    public function __construct(
        LogSpesialisRepository $logSpesialisRepository,
        NotificationService $notificationService,
        LogTindakanRepository $logTindakanRepository,
        OdontogramService $odontogramService
    )
    {
        $this->notificationService = $notificationService;
        $this->logSpesialisRepository = $logSpesialisRepository;
        $this->logTindakanRepository = $logTindakanRepository;
        $this->odontogramService = $odontogramService;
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
            if (isset($request->created_at)) {
                if (!isset($request->dokter_id) || $request->dokter_id == null) {
                    $response = [
                        'status' => false,
                        'message' => 'Pastikan saudara telah memilih dokter'
                    ];
                    return response()->json($response);
                }
            }
            $this->logSpesialisRepository->update(
                $spesialisId,
                json_encode($information),
                $request->dokter_id,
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
                    WHERE log_type='Spesialis' AND log_table='log_spesialis' AND log_id=$spesialisId;"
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
                $logTindakanRepository->simpanTindakan($request, 'Spesialis', 'log_spesialis', $request->spesialis_id);
            }

            $resultOdontogram = $this->odontogramService->save($request, 'Spesialis', 'log_spesialis', $request->spesialis_id);
            // dd($resultOdontogram);
            // //Simpan data odontogram
            // if (isset($request->diagnosa_id)) {
            //     $posisiGigi     = $request->posisi_gigi;
            //     $diagnosaId     = $request->diagnosa_id;
            //     $terapiId       = $request->terapi_id;

            //     DB::delete(
            //         "DELETE FROM log_odontogram_detail
            //         WHERE log_odontogram_id IN (
            //             SELECT id FROM log_odontogram
            //             WHERE log_type='Spesialis'
            //             AND log_id=$request->spesialis_id
            //             AND keterangan='Odontogram'
            //         );
            //         "
            //     );

            //     $logOdontogram = LogOdontogram::where('log_type', '=', 'Spesialis')
            //         ->where('log_id', '=', $request->spesialis_id)
            //         ->where('keterangan', '=', 'Odontogram')
            //         ->first();

            //     if ($logOdontogram==null) {
            //         $logOdontogramId = LogOdontogram::create(
            //             [
            //                 'log_type'      => 'Spesialis',
            //                 'log_table'     => 'log_spesialis',
            //                 'log_id'        => $request->spesialis_id,
            //                 'keterangan'    => 'Odontogram',
            //                 'user_id'       => Auth::user()->id,
            //                 'pasien_id'     => $request->pasien_id
            //             ]
            //         )->id;
            //     } else {
            //         $logOdontogramId = $logOdontogram->id;
            //     }

            //     for ($i=0; $i < count($diagnosaId); $i++) {
            //         if ($diagnosaId[$i]<>null) {
            //             LogOdontogramDetail::create(
            //                 [
            //                     'log_odontogram_id'     => $logOdontogramId,
            //                     'posisi_gigi'           => $posisiGigi[$i],
            //                     'diagnosa_id'           => $diagnosaId[$i],
            //                     'tindakan_id'           => $terapiId[$i]
            //                 ]
            //             );
            //         }
            //     }
            // }

            // // Simpan data mukosa
            // if (isset($request->keterangan_mukosa)) {
            //     $mukosaNomor        = $request->mukosa_nomor;
            //     $keteranganMukosa   = $request->keterangan_mukosa;
            //     $isDbn              = $request->is_dbn; // Dalam Batas Normal

            //     DB::delete(
            //         "DELETE FROM log_odontogram_detail
            //         WHERE log_odontogram_id IN (
            //             SELECT id FROM log_odontogram
            //             WHERE log_type='Spesialis'
            //             AND log_id=$request->spesialis_id
            //             AND keterangan='Mukosa'
            //         );
            //         "
            //     );

            //     $logMukosa = LogOdontogram::where('log_type', '=', 'Spesialis')
            //         ->where('log_id', '=', $request->spesialis_id)
            //         ->where('keterangan', '=', 'Mukosa')
            //         ->first();

            //     if ($logMukosa==null) {
            //         $logMukosaId = LogOdontogram::create(
            //             [
            //                 'log_type'      => 'Spesialis',
            //                 'log_table'     => 'log_spesialis',
            //                 'log_id'        => $request->spesialis_id,
            //                 'keterangan'    => 'Mukosa',
            //                 'user_id'       => Auth::user()->id,
            //                 'pasien_id'     => $request->pasien_id
            //             ]
            //         )->id;
            //     } else {
            //         $logMukosaId = $logMukosa->id;
            //     }

            //     for ($i=0; $i < count($keteranganMukosa); $i++) {
            //         if ($isDbn[$i] == null) {
            //             throw new \Exception("Yang terhormat DPJP / Perawat kolom pertanyaan apakah dalam batas normal wajib diisi", 500);
            //         }
            //         if ($keteranganMukosa[$i]==null) {
            //             throw new \Exception("Yang terhormat DPJP / Perawat kolom keterangan wajib diisi", 500);
            //         }
            //         if ($keteranganMukosa[$i]<>null) {
            //             LogOdontogramDetail::create(
            //                 [
            //                     'log_odontogram_id'             => $logMukosaId,
            //                     'posisi_gigi'                   => $mukosaNomor[$i],
            //                     'keterangan_odontogram_detail'  => $keteranganMukosa[$i],
            //                     'is_dbn'                        => $isDbn[$i]
            //                 ]
            //             );
            //         }
            //     }
            // }

            // Simpan data Bahan
            if (isset($request->id_bahan)) {
                $idBahan            = $request->id_bahan;
                $namaBahan          = $request->nama_bahan;
                $kodeBahan         = $request->kode_bahan;
                $hargaBeliBahan        = $request->harga_beli_bahan;
                $hargaPokokBahan        = $request->harga_pokok_bahan;
                $hargaJualBahan         = $request->harga_jual_bahan;
                $jumlahBahan      = $request->jumlah_bahan;

                LogBahan::destroy(LogBahan::where('log_id', '=', $spesialisId)->pluck('id'));

                if (isset($request->spesialis_dokterid)) {
                    $dokterId = $request->spesialis_dokterid;
                } else {
                    $dokterId = LogSpesialis::where('log_pendaftaran_id', '=', $log_pendaftaran_id)->first()->dokter_id;
                }

                for ($i=0; $i < count($idBahan); $i++) {
                        LogBahan::create(
                            [
                                'log_type'      => 'Spesialis',
                                'log_table'     => 'log_spesialis',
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

                DB::delete(
                    "DELETE FROM log_resep_detail
                    WHERE log_resep_id IN (
                        SELECT id FROM log_resep
                        WHERE log_type='Spesialis'
                        AND log_id=$spesialisId
                    );
                    "
                );

                $logResep = LogResep::where('log_type', '=', 'Spesialis')
                    ->where('log_id', '=', $spesialisId)
                    ->where('log_table', '=', 'log_spesialis')
                    ->first('id');

                if (isset($request->spesialis_dokterid)) {
                    $dokterId = $request->spesialis_dokterid;
                } else {
                    $dokterId = LogSpesialis::where('log_pendaftaran_id', '=', $log_pendaftaran_id)->first()->dokter_id;
                }

                if ($logResep == null) {
                    $logResep = LogResep::create(
                        [
                            'log_type'      => 'Spesialis',
                            'log_table'     => 'log_spesialis',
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
                        $dataToNotif->title = "Spesialis #$spesialisId";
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

                RiwayatPasien::where('log_pendaftaran_id', $log_pendaftaran_id)
                    ->where('log_type', '=', 'Farmasi')
                    ->update(
                        [
                            'total_cost' => array_sum($request->harga_obat)
                        ]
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
                'message'       => 'Simpan Data Gagal',
                'notes'       => $e->getMessage(),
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
}
