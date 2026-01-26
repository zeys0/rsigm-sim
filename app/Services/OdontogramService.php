<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\LogOdontogram;
use App\LogOdontogramDetail;

class OdontogramService
{
    /**
     * @param int $pendaftaranId
     * @param int $userId
     * @param int $pasienId
     * @param $referensi
     */
    public function save(Request $request, String $logType, String $logTable, String $logID)
    {
        $logMukosaId        = null;
        $logOdontogramId    = null;

        DB::delete(
            "DELETE FROM log_odontogram_detail
            WHERE log_odontogram_id IN (
                SELECT id FROM log_odontogram
                WHERE log_type='$logType'
                    AND log_id=$logID
                    AND form_id IS NULL
            );"
        );

        //Odontogram
        if (isset($request->diagnosa_id)) {
            $posisiGigi     = $request->posisi_gigi;
            $diagnosaId     = $request->diagnosa_id;
            $kodeDiagnosa   = $request->kode_diagnosa;
            $namaDiagnosa   = $request->nama_diagnosa;
            $terapiId       = $request->terapi_id;
            $kodeTerapi     = $request->kode_terapi;
            $namaTerapi     = $request->nama_terapi;
            $simbolTerapi   = $request->simbol_terapi;


            $logOdontogram = LogOdontogram::where('log_type', '=', $logType)
                ->where('log_id', '=', $logID)
                ->where('keterangan', '=', 'Odontogram')
                ->first();

            if ($logOdontogram == null) {
                $logOdontogramId = LogOdontogram::create(
                    [
                        'log_type'      => $logType,
                        'log_table'     => $logTable,
                        'log_id'        => $logID,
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
                            'log_odontogram_id' => $logOdontogramId,
                            'posisi_gigi'       => $posisiGigi[$i],
                            'diagnosa_id'       => $diagnosaId[$i],
                            'kode_diagnosa'     => $kodeDiagnosa[$i],
                            'diagnosa'          => $namaDiagnosa[$i],
                            'tindakan_id'       => isset($terapiId[$i]) ? $terapiId[$i] : null,
                            'kode_tindakan'     => isset($kodeTerapi[$i]) ? $kodeTerapi[$i] : null,
                            'tindakan'          => isset($namaTerapi[$i]) ? $namaTerapi[$i] : null,
                            'simbol_odontogram' => isset($simbolTerapi[$i]) ? $simbolTerapi[$i] : null
                        ]
                    );
                }
            }
        }

        //Mukosa Mulut
        if (isset($request->keterangan_mukosa)) {
            $mukosaNomor        = $request->mukosa_nomor;
            $keteranganMukosa   = $request->keterangan_mukosa;
            $isDbn              = $request->is_dbn_main == null ? 0 : 1; // Dalam Batas Normal
            $logMukosa = LogOdontogram::where('log_type', '=', $logType)
                ->where('log_id', '=', $logID)
                ->where('keterangan', '=', 'Mukosa')
                ->first();

            if ($logMukosa == null) {
                $logMukosaId = LogOdontogram::create(
                    [
                        'log_type'      => $logType,
                        'log_table'     => $logTable,
                        'log_id'        => $logID,
                        'keterangan'    => 'Mukosa',  //Odontogram atau Mukosa
                        'user_id'       => Auth::user()->id,
                        'pasien_id'     => $request->pasien_id
                    ]
                )->id;
            } else {
                $logMukosaId = $logMukosa->id;
            }

            for ($i = 0; $i < count($keteranganMukosa); $i++) {
                if ($keteranganMukosa[$i]==null) {
                    throw new \Exception("Yang terhormat DPJP / Perawat kolom keterangan wajib diisi", 500);
                }
                if ($keteranganMukosa[$i] <> null) {
                    LogOdontogramDetail::create(
                        [
                            'log_odontogram_id'             => $logMukosaId,
                            'posisi_gigi'                   => $mukosaNomor[$i],
                            'keterangan_odontogram_detail'  => $keteranganMukosa[$i],
                            'is_dbn'                        => $isDbn
                        ]
                    );
                }
            }
        }

        $result = [
            "odontrogramID" => $logOdontogramId,
            "mukosaID" => $logMukosaId
        ];

        return $result;
    }

    public function saveV2(Request $request, String $logType, String $logTable, String $logID)
    {
        $logMukosaId        = null;
        $logOdontogramId    = null;

        // validasi dulu apakah data ada atau tidak, jika ada maka di delete dulu
        $dataOdontogram = $request->odontogram;
        if ($dataOdontogram != null) {
            foreach($dataOdontogram as $tipe => $odontogram) {
                if (isset($odontogram['diagnosa_id'])) {
                    $posisiGigi     = $odontogram['posisi_gigi'];
                    $diagnosaId     = $odontogram['diagnosa_id'];
                    $kodeDiagnosa   = $odontogram['kode_diagnosa'];
                    $namaDiagnosa   = $odontogram['nama_diagnosa'];
                    $terapiId       = $odontogram['terapi_id'];
                    $kodeTerapi     = $odontogram['kode_terapi'];
                    $namaTerapi     = $odontogram['nama_terapi'];
                    $simbolTerapi   = $odontogram['simbol_terapi'];
                    $tipeForm       = $tipe;


                    $logOdontogram = LogOdontogram::where('log_type', '=', $logType)
                        ->where('log_id', '=', $logID)
                        ->where('keterangan', '=', 'Odontogram')
                        ->where('form_id', '=', $tipeForm)
                        ->first();

                    if ($logOdontogram == null) {
                        $logOdontogramId = LogOdontogram::create(
                            [
                                'log_type'      => $logType,
                                'log_table'     => $logTable,
                                'log_id'        => $logID,
                                'keterangan'    => 'Odontogram',        // Odontogram atau Mukosa
                                'form_id'       => $tipeForm ?? null,   // Nama Form (Rawat Inap dan IBS)
                                'user_id'       => Auth::user()->id,
                                'pasien_id'     => $request->pasien_id
                            ]
                        )->id;
                    } else {
                        $logOdontogramId = $logOdontogram->id;
                    }

                    DB::delete(
                "DELETE FROM log_odontogram_detail
                        WHERE log_odontogram_id IN (
                            SELECT id FROM log_odontogram
                            WHERE log_type='$logType'
                                AND log_id=$logID
                                AND form_id='$tipe'
                        );"
                    );

                    for ($i = 0; $i < count($diagnosaId); $i++) {
                        if ($diagnosaId[$i] !== null) {
                            $detailCreated = LogOdontogramDetail::create(
                                [
                                    'log_odontogram_id' => $logOdontogramId,
                                    'posisi_gigi'       => $posisiGigi[$i],
                                    'diagnosa_id'       => $diagnosaId[$i],
                                    'kode_diagnosa'     => $kodeDiagnosa[$i],
                                    'diagnosa'          => $namaDiagnosa[$i],
                                    'tindakan_id'       => isset($terapiId[$i]) ? $terapiId[$i] : null,
                                    'kode_tindakan'     => isset($kodeTerapi[$i]) ? $kodeTerapi[$i] : null,
                                    'tindakan'          => isset($namaTerapi[$i]) ? $namaTerapi[$i] : null,
                                    'simbol_odontogram' => isset($simbolTerapi[$i]) ? $simbolTerapi[$i] : null
                                ]
                            );
                        }
                    }
                }
            }
        }

        // validasi dulu apakah data ada atau tidak, jika ada maka di delete dulu
        $dataMukosa = $request->mukosa;
        // dd($dataMukosa);
        if ($dataMukosa != null) {
            foreach($dataMukosa as $tipe => $mukosa) {
                if (isset($mukosa['posisi_gigi'])) {
                    $posisiGigi         = $mukosa['posisi_gigi'];
                    $keteranganMukosa   = $mukosa['keterangan_mukosa'];
                    $tipeForm           = $tipe;


                    $logOdontogram = LogOdontogram::where('log_type', '=', $logType)
                        ->where('log_id', '=', $logID)
                        ->where('keterangan', '=', 'Mukosa')
                        ->where('form_id', '=', $tipeForm)
                        ->first();

                    if ($logOdontogram == null) {
                        $logMukosaId = LogOdontogram::create(
                            [
                                'log_type'      => $logType,
                                'log_table'     => $logTable,
                                'log_id'        => $logID,
                                'keterangan'    => 'Mukosa',        // Odontogram atau Mukosa
                                'form_id'       => $tipeForm ?? null,   // Nama Form (Rawat Inap dan IBS)
                                'user_id'       => Auth::user()->id,
                                'pasien_id'     => $request->pasien_id
                            ]
                        )->id;
                    } else {
                        $logMukosaId = $logOdontogram->id;
                    }

                    DB::delete(
                "DELETE FROM log_odontogram_detail
                        WHERE log_odontogram_id IN (
                            SELECT id FROM log_odontogram
                            WHERE log_type='$logType'
                                AND log_id=$logID
                                AND form_id='$tipe'
                        );"
                    );

                    // dd($diagnosaId);
                    for ($i = 0; $i < count($posisiGigi); $i++) {
                        if ($posisiGigi[$i] !== null) {
                            $detailCreated2 = LogOdontogramDetail::create(
                                [
                                    'log_odontogram_id'             => $logMukosaId,
                                    'posisi_gigi'                   => $posisiGigi[$i],
                                    'keterangan_odontogram_detail'  => $keteranganMukosa[$i]
                                ]
                            );
                        }
                    }
                }
            }
        }
        $result = [
            "odontrogramID" => $logOdontogramId ?? null,
            "mukosaID" => $logMukosaId ?? null
        ];

        return $result;
    }

    public function createFromLastData(String $logType, String $logTable, String $logID, String $pasienID)
    {
        $logMukosaId        = null;
        $logOdontogramId    = null;

        //Find Last Odontogram Result First before create New LogOdontogram
        $LastOdontogram = LogOdontogram::where('pasien_id', '=', $pasienID)
            ->where('keterangan', '=', 'Odontogram')
            ->orderBy('id', 'DESC')
            ->first();

        $logOdontogramId = LogOdontogram::create(
            [
                'log_type'      => $logType,
                'log_table'     => $logTable,
                'log_id'        => $logID,
                'keterangan'    => 'Odontogram',
                'user_id'       => Auth::user()->id,
                'pasien_id'     => $pasienID
            ]
        )->id;

        $logOdontogramId = (isset($logOdontogramId->id)) ? $logOdontogramId->id : null;

        if ($LastOdontogram) {
            foreach ($LastOdontogram->odontogram_detail as $LastOdontogramDetail) {
                LogOdontogramDetail::create(
                    [
                        'log_odontogram_id' => $logOdontogramId,
                        'posisi_gigi'       => $LastOdontogramDetail->posisi_gigi,
                        'diagnosa_id'       => $LastOdontogramDetail->diagnosa_id,
                        'kode_diagnosa'     => $LastOdontogramDetail->kode_diagnosa,
                        'diagnosa'          => $LastOdontogramDetail->diagnosa,
                        'tindakan_id'       => $LastOdontogramDetail->tindakan_id,
                        'kode_tindakan'     => $LastOdontogramDetail->kode_tindakan,
                        'tindakan'          => $LastOdontogramDetail->tindakan,
                        'simbol_odontogram' => $LastOdontogramDetail->simbol_odontogram
                    ]
                );
            }
        }

        $logMukosaId = LogOdontogram::create(
            [
                'log_type'      => 'Oral Screening',
                'log_table'     => 'log_oral_screening',
                'log_id'        => $logID,
                'keterangan'    => 'Mukosa',
                'user_id'       => Auth::user()->id,
                'pasien_id'     => $pasienID
            ]
        );
        $logMukosaId = (isset($logMukosaId->id)) ? $logMukosaId->id : null;

        $result = [
            "odontrogramID" => $logOdontogramId,
            "mukosaID" => $logMukosaId
        ];

        return $result;
    }
}
