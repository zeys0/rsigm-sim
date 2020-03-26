<?php

namespace App\Services;

use App\Helpers\CustomHelpers;
use App\Models\StatusTransaksi;
use App\LogSpesialis;
use App\LogResep;
use App\LogFarmasi; 
use App\LogResepDetail;
use App\LogFarmasiDetail;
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
        $log_pendaftaran_id = $request->log_pendaftaran_id;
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

            if (isset($request->finalize)) {
                DB::update(
                    "UPDATE riwayat_pasien SET log_status='Done' 
                    WHERE log_type='Spesialis' AND log_table='log_spesialis' AND log_id=$spesialisId;"
                );
            }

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
            }
            DB::commit();
            $response   = array(
                'status'        => true,
                'message'       => 'Simpan Resep Sukses',
            );
        } catch (\Exception $e) {
            DB::rollback();
            $response   = array(
                'status'        => false,
                'message'       => 'Gagal Menyimpan Resep',
            );
        }
        return response()->json($response);
    }
}
