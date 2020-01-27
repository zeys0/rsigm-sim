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
        DB::beginTransaction();
        try {
            $this->logSpesialisRepository->update(
                $spesialisId,
                json_encode($information),
                $request->dokter_id,
                isset($request->finalize) ? StatusTransaksi::DONE : StatusTransaksi::READY
            );

            $logSpesialisId = $request->spesialis_id;

            if (isset($request->id_obat)) {
                $idObat   = $request->id_obat;
                $namaObat   = $request->nama_obat;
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
                    
                if (isset($request->dokter_id)) {
                    $dokterId = $request->dokter_id;
                } else {
                    $dokterId = LogSpesialis::where('log_pendaftaran_id', '=', $logSpesialisId)->first()->dokter_id;
                }
                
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
            DB::commit();
            $response   = array(
                'status'        => true,
                'message'       => 'Edit Transaksi Sukses',
                'kode_trans'    => $request->kode_jual
            );
        } catch (\Exception $e) {
            DB::rollback();
            //throw $th;
            $response   = array(
                'status'        => false,
                'message'       => 'Simpan Transaksi Gagal.',
                'note'          => $e->getMessage()
            );
        }
        return response()->json($response);
    }
}
