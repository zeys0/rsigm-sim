<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\LogKontrol;

class JadwalKontrolService
{
    /**
     * @param int $pendaftaranId
     * @param int $userId
     * @param int $pasienId
     * @param $referensi
     */
    public function save(Request $request, String $logType, String $logTable, String $logID, String $logPendaftaranID)
    {
        $logMukosaId        = null;
        $logOdontogramId    = null;

        DB::delete(
            "DELETE FROM log_odontogram_detail
            WHERE log_odontogram_id IN (
                SELECT id FROM log_odontogram
                WHERE log_type='$logType'
                AND log_id=$logID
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

    public function isExist(String $logPendaftaranID)
    {
        $data = LogKontrol::where('log_pendaftaran_id', $logPendaftaranID)->first();
        if ($data==null) {
            return false;
        }
        return true;
    }
}
