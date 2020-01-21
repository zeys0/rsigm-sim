<?php

namespace App\Services;

use App\Models\StatusTransaksi;
use App\Repositories\LogSpesialisRepository;
use Illuminate\Http\Request;
use App\LogOdontogram;
use App\LogOdontogramDetail;
use DB;
use Auth;

class SpesialisService
{
    protected $logSpesialisRepository;

    public function __construct(LogSpesialisRepository $logSpesialisRepository)
    {
        $this->logSpesialisRepository = $logSpesialisRepository;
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

        unset($information['_token']);
        unset($information['_method']);
        unset($information['spesialis_id']);

        $this->logSpesialisRepository->update(
            $spesialisId,
            json_encode($information),
            $request->dokter_id,
            isset($request->finalize) ? StatusTransaksi::DONE : StatusTransaksi::READY,
        );


        if (isset($request->diagnosa_id)) {
            $posisiGigi     = $request->posisi_gigi;
            $diagnosaId     = $request->diagnosa_id;

            DB::delete(
                "DELETE FROM log_odontogram_detail 
                WHERE log_odontogram_id IN (
                    SELECT id FROM log_odontogram 
                    WHERE log_type='Spesialis' 
                    AND log_id=$spesialisId
                );
                "
            );

            $logOdontogram = LogOdontogram::where('log_type', '=', 'Spesialis')
                ->where('log_id', '=', $spesialisId)
                ->where('keterangan', '=', 'Odontogram')
                ->first();

            if ($logOdontogram==null) {
                $logOdontogramId = LogOdontogram::create(
                    [
                        'log_type'      => 'Spesialis',
                        'log_table'     => 'log_spesialis',
                        'log_id'        => $request->spesialis_id,
                        'keterangan'    => 'Odontogram',                      //Odontogram atau Mukosa
                        'user_id'       => Auth::user()->id,
                        'pasien_id'     => $request->pasien_id
                    ]
                )->id;
            } else {
                $logOdontogramId = $logOdontogram->id;
            }

            for ($i=0; $i < count($diagnosaId); $i++) { 
                if ($diagnosaId[$i]<>null) {
                    LogOdontogramDetail::create(
                        [
                            'log_odontogram_id'     => $logOdontogramId,
                            'posisi_gigi'           => $posisiGigi[$i],
                            'diagnosa_id'           => $diagnosaId[$i]
                        ]
                    );
                }
            }
        }

        if (isset($request->keterangan_mukosa)) { 
            $mukosaNomor        = $request->mukosa_nomor;
            $keteranganMukosa   = $request->keterangan_mukosa;

            $logMukosa = LogOdontogram::where('log_type', '=', 'Spesialis')
                ->where('log_id', '=', $spesialisId)
                ->where('keterangan', '=', 'Mukosa')
                ->first();
            
            if ($logMukosa==null) {
                $logMukosaId = LogOdontogram::create(
                    [
                        'log_type'      => 'Spesialis',
                        'log_table'     => 'log_spesialis',
                        'log_id'        => $request->spesialis_id,
                        'keterangan'    => 'Mukosa',                      //Odontogram atau Mukosa
                        'user_id'       => Auth::user()->id,
                        'pasien_id'     => $request->pasien_id
                    ]
                )->id;
            } else {
                $logMukosaId = $logMukosa->id;
            }
            
            for ($i=0; $i < count($keteranganMukosa); $i++) { 
                if ($keteranganMukosa[$i]<>null) {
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
    }
}
