<?php

namespace App\Services;

use App\Models\StatusTransaksi;
use App\LogSpesialis;
use App\LogResep;
use App\LogResepDetail;
use App\Repositories\LogSpesialisRepository;
use Illuminate\Http\Request;
use Auth;
use DB;

class SpesialisService
{
    protected $logSpesialisRepository;

    public function __construct(LogSpesialisRepository $logSpesialisRepository)
    {
        $this->logSpesialisRepository = $logSpesialisRepository;
    }

        /**
     * @param int $pendaftaranId
     * @param int $userId
     * @param int $pasienId
     * @param $referensi
     */
    public function createSpesialis(int $pendaftaranId, int $userId, int $pasienId, int $dokterId)
    {
        $logId = LogSpesialis::create(
            [
                'log_pendaftaran_id' => $pendaftaranId,
                'datetime' => date('Y-m-d H:i:s'),
                'user_id' => $userId,
                'pasien_id' => $pasienId,
                'dokter_id' => $dokterId,
                'information' => [],
                'status' => StatusTransaksi::READY,
            ]
        )->id;

        $logResepId = LogResep::create(
            [
                'log_type'      => 'Spesialis',
                'log_table'     => 'log_spesialis',
                'log_id'        => $logId,
                'user_id'       => Auth::user()->id,
                'dokter_id'     => $dokterId
            ]
        )->id;

        return  $this->riwayatPasienRepository->create(
            $pendaftaranId,
            $pasienId,
            '',
            LogType::SPESIALIS,
            'log_spesialis',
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

        unset($information['_token']);
        unset($information['_method']);
        unset($information['spesialis_id']);

        $this->logSpesialisRepository->update(
            $spesialisId,
            json_encode($information),
            $request->dokter_id,
            isset($request->finalize) ? StatusTransaksi::DONE : StatusTransaksi::READY,
        );

        $logSpesialisId = $request->spesialis_id;

        if (isset($request->id_obat)) {
            $idObat   = $request->id_obat;
            $namaObat   = $request->nama;
            $dosisObat   = $request->dosis_obat;
            $jumlahObat   = $request->jumlah_obat;
            $caraPemberianObat   = $request->cara_pemberian_obat;
            $waktuPemberianObat   = $request->waktu_pemberian_obat;
            $hargaJualObat   = $request->harga_obat;

            DB::delete(
                "DELETE FROM log_resep_detail 
                WHERE log_resep_id IN (
                    SELECT id FROM log_resep 
                    WHERE log_type='Spesialis' 
                    AND log_id=$logSpesialisId
                );
                "
            );
            
            $logResep = LogResep::where('log_type', '=', 'Spesialis')
            ->where('log_id', '=', $logSpesialisId)
            ->where('log_table', '=', 'log_spesialis')
            ->first();
            
            if ($logResep == null) {
                $logResep = LogResep::create(
                    [
                        'log_type'      => 'Spesialis',
                        'log_table'     => 'log_spesialis',
                        'log_id'        => $logSpesialisId,
                        'user_id'       => Auth::user()->id,
                        'dokter_id'     => $dokterId
                    ]
                );
            }
                
    
            if (isset($request->dokter_id)) {
                $dokterId = $request->dokter_id;
            } else if (isset($logResep)) {
                $dokterId = $logResep->dokter_id;
            } else {
                $dokterId = LogSpesialis::where('log_pendaftaran_id', '=', $logSpesialisId)->first()->dokter_id;
            }

            for ($i=0; $i < count($idObat); $i++) { 
                if ($idObat[$i]<>null) {
                    LogResepDetail::create(
                        [
                            'log_resep_id'     => $logResep->id,
                            'obat_id'          => $idObat[$i],
                            'dosis'            => $dosisObat[$i],
                            'jumlah'           => $jumlahObat[$i],
                            'cara_pemberian'   => $caraPemberianObat[$i],
                            'waktu_pemberian'  => $waktuPemberianObat[$i],
                            'harga_jual'       => $hargaJualObat[$i],
                            'nama_obat'        => $namaObat[$i]
                        ]
                    );
                }
            }
        }
    }
}
