<?php

namespace App\Services;

use App\Helpers\CustomHelpers;

use App\Models\LogType;
use App\Models\StatusTransaksi;

use App\Repositories\LogIgdRepository;
use App\Repositories\RiwayatPasienRepository;

use App\MasterTarif;
use App\LogTindakan;
use App\LogTindakanKaryawan;
use App\LogOdontogram;
use App\LogOdontogramDetail;
use App\LogFarmasi;
use App\LogFarmasiDetail;
use App\MasterUnit;
use App\RiwayatPasien;
use App\LogResep;
use App\LogResepDetail;
use App\LogIgd;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use Datatables;
use stdClass;

class IgdService
{
    protected $riwayatPasienRepository;
    protected $logIgdRepository;
    protected $notificationService;

    public function __construct(RiwayatPasienRepository $riwayatPasienRepository, LogIgdRepository $logIgdRepository, NotificationService $notificationService)
    {
        $this->riwayatPasienRepository = $riwayatPasienRepository;
        $this->logIgdRepository = $logIgdRepository;
        $this->notificationService = $notificationService;
    }

    public function createLogIgd(int $pendaftaranId, String $igdType, int $userId, int $pasienId, ?string $keluhan, ?int $unitId)
    {
        $igd = $this->logIgdRepository->create(
            $pendaftaranId,
            $userId,
            $pasienId,
            [
                'keluhan_utama' => $keluhan,
                'igd_type' => $this->igdType($igdType),
                'form_type' => $this->igdFormType($igdType),
            ]
        );

        return $this->riwayatPasienRepository->create(
            $pendaftaranId,
            $unitId,
            $pasienId,
            '',
            LogType::IGD,
            'log_igd',
            $igd->id,
            ''
        );
    }

    public function update(Request $request)
    {
        
        $information = array_filter($request->all());
        unset($information['_token']);
        unset($information['_method']);
        unset($information['igd_id']);
        unset($information['keluhan_utama']);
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
                isset($request->finalize) ? StatusTransaksi::DONE : StatusTransaksi::READY
            );

            $validasiFarmasi = RiwayatPasien::where('log_pendaftaran_id', $request->log_pendaftaran_id)->count();

            if (isset($request->finalize)) {
                DB::update(
                    "UPDATE riwayat_pasien SET log_status='Done' 
                    WHERE log_type='IGD' AND log_table='log_igd' AND log_id=$request->igd_id;"
                );

                if ($validasiFarmasi == 4 ) { 
                    RiwayatPasien::where('log_pendaftaran_id', $request->log_pendaftaran_id)
                        ->where('log_type', 'Farmasi')->update(
                            [
                                'log_status' => 'Done'
                            ]
                        );
                }

            }

            // Simpan Tindakan 
            if (!empty($request->tindakan_id)) {
                $tarif_jenis_id = MasterUnit::where('id', '=', '7')->value('tarif_jenis_id');
                $masterTarif    = MasterTarif::with('masterTindakan', 'jenisTarif')
                    ->where('tindakan_id', $request->tindakan_id)
                    ->where('tarif_jenis_id', $tarif_jenis_id)
                    ->first();

                if ($masterTarif == null) {
                    $response = array(
                        'status' => false,
                        'message' => 'Jenis Tarif masih kosong, Harap isi tindakan',
                        'note' => ''
                    );
                    return response()->json($response);
                }


                $LogTindakanId = LogTindakan::create(
                    [
                        'log_type'          => 'IGD',
                        'log_table'         => 'log_igd',
                        'log_pendaftaran_id' => $request->log_pendaftaran_id,
                        'log_id'            => $request->igd_id,
                        'pasien_id'         => $request->pasien_id,
                        'tindakan_id'       => $request->tindakan_id,
                        'tarif_jenis_id'    => $tarif_jenis_id,
                        'keterangan'        => $request->keterangan_tindakan,
                        'kode_tindakan'     => $masterTarif->masterTindakan->kode_tindakan,
                        'nama_tindakan'     => $masterTarif->masterTindakan->tindakan,
                        'nama_tarif_jenis'  => $masterTarif->jenisTarif->nama_tarif_jenis,
                        'fixed_cost'        => $masterTarif->fixed_cost,
                        'variable_cost'     => $masterTarif->variable_cost,
                        'total_cost'        => $masterTarif->total_cost,
                        'laba'              => $masterTarif->laba,
                        'harga_jual'        => $masterTarif->harga_jual,
                        'jasa_medis'        => $masterTarif->jasa_medis,
                        'tarif'             => $masterTarif->tarif,
                        'tarif_pembulatan'  => $masterTarif->tarif_pembulatan,
                        'user_id'           => Auth::user()->id
                    ]
                )->id;

                $total_cost = LogTindakan::where('log_type', '=', 'IGD')->where('log_id', '=', $request->igd_id)->sum('tarif_pembulatan');
                RiwayatPasien::where('log_pendaftaran_id', '=', $request->log_pendaftaran_id)
                    ->where('log_id', '=', $request->igd_id)
                    ->update(
                        [
                            'total_cost' => $total_cost
                        ]
                    );

                if (!empty($request->tenaga_medis_id)) {
                    for ($i = 0; $i < count($request->tenaga_medis_id); $i++) {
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
                    WHERE log_type='IGD' 
                    AND log_id=$request->igd_id
                );
                "
                );

                $logOdontogram = LogOdontogram::where('log_type', '=', 'IGD')
                    ->where('log_id', '=', $request->igd_id)
                    ->where('keterangan', '=', 'Odontogram')
                    ->first();

                if ($logOdontogram == null) {
                    $logOdontogramId = LogOdontogram::create(
                        [
                            'log_type'      => 'IGD',
                            'log_table'     => 'log_igd',
                            'log_id'        => $request->igd_id,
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
                    ->where('log_id', '=', $request->igd_id)
                    ->where('keterangan', '=', 'Mukosa')
                    ->first();

                if ($logMukosa == null) {
                    $logMukosaId = LogOdontogram::create(
                        [
                            'log_type'      => 'IGD',
                            'log_table'     => 'log_igd',
                            'log_id'        => $request->igd_id,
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
                        WHERE log_type='IGD' 
                        AND log_id=$request->igd_id
                    );
                    "
                );
                
                $logResep = LogResep::where('log_type', '=', 'IGD')
                    ->where('log_id', '=', $request->igd_id)
                    ->where('log_table', '=', 'log_igd')
                    ->first('id');
                    
                if (isset($request->spesialis_dokterid)) {
                    $dokterId = $request->spesialis_dokterid;
                } else {
                    $dokterId = LogIgd::where('log_pendaftaran_id', '=', $request->log_pendaftaran_id)->first()->dokter_id;
                }
                
                if ($logResep == null) {
                    $logResep = LogResep::create(
                        [
                            'log_type'      => 'IGD',
                            'log_table'     => 'log_igd',
                            'log_id'        => $request->igd_id,
                            'user_id'       => Auth::user()->id,
                            'dokter_id'     => $dokterId
                        ]
                    );

                    $logFarmasi = LogFarmasi::where('log_pendaftaran_id', $request->log_pendaftaran_id)
                        ->update(
                            ['log_resep_id' => $logResep->id]
                        ); 
                    
                    // Insert Notification
                    if (!$this->notificationService->checkNotification($logResep['log_type'], $logResep['log_id'])) {
                        $logFarmasiId           = LogFarmasi::where('log_pendaftaran_id', $request->log_pendaftaran_id)->first();
                        $dataToNotif            = new stdClass();
                        $dataToNotif->log_type  = "Farmasi";
                        $dataToNotif->log_id    = $logFarmasiId->id;
                        $dataToNotif->log_table = 'log_farmasi';
                        $dataToNotif->title     = "IGD #$request->igd_id";
                        $dataToNotif->deskripsi = "Resep baru ditambahkan";
                        $dataToNotif->url       = "/pendaftaran/$request->log_pendaftaran_id";
                        
                        $userFarmasi = User::where('users_groups_id', $this->notificationService::USER_GROUP_FARMASI)->get();

                        foreach ($userFarmasi as $farmasi) {
                            $dataToNotif->to_id = $farmasi->id;

                            $this->notificationService->insert($dataToNotif);
                        }
                    }
                }

                $logFarmasi = LogFarmasi::where('log_pendaftaran_id', $request->log_pendaftaran_id)->value('id');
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
                        if ($jumlahObat[$i] == 0) {
                            $response = [
                                'status' => false,
                                'message' => 'Jumlah obat tidak boleh sama dengan 0'
                            ];
                            return response()->json($response);
                        }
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
