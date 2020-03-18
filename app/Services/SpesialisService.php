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

            $logSpesialisId = $request->spesialis_id;

            // Simpan Tindakan
            // if (!empty($request->tindakan_id)) {
            //     $tarif_jenis_id = MasterUnit::where('id', '=', '7')->value('tarif_jenis_id');
            //     $masterTarif = MasterTarif::with('masterTindakan', 'jenisTarif')
            //         ->where('tindakan_id', $request->tindakan_id)
            //         ->where('tarif_jenis_id', $tarif_jenis_id)
            //         ->first();

            //     if ($masterTarif == null) {
            //         $response = array(
            //             'status' => false,
            //             'message' => 'Jenis Tarif masih kosong, Harap isi tindakan' ,
            //             'note' => ''
            //         );
            //         return response()->json($response);
            //     }

            //     DB::beginTransaction();
            //     try {

            //         $LogTindakanId = LogTindakan::create(
            //             [
            //                 'log_type'      => 'IGD',
            //                 'log_table'     => 'log_igd',
            //                 'log_id'        => $request->igd_id,
            //                 'tindakan_id'   => $request->tindakan_id,
            //                 'tarif_jenis_id' => $tarif_jenis_id,
            //                 'keterangan'    => $request->keterangan_tindakan,
            //                 'kode_tindakan' => $masterTarif->masterTindakan->kode_tindakan, 
            //                 'nama_tindakan' => $masterTarif->masterTindakan->tindakan, 
            //                 'nama_tarif_jenis' => $masterTarif->jenisTarif->nama_tarif_jenis,
            //                 'fixed_cost' => $masterTarif->fixed_cost,
            //                 'variable_cost' => $masterTarif->variable_cost ,
            //                 'total_cost' => $masterTarif->total_cost,  
            //                 'laba' => $masterTarif->laba, 
            //                 'harga_jual' => $masterTarif->harga_jual, 
            //                 'jasa_medis' => $masterTarif->jasa_medis,  
            //                 'tarif' => $masterTarif->tarif,
            //                 'tarif_pembulatan' => $masterTarif->tarif_pembulatan, 
            //                 'user_id'       => Auth::user()->id
            //             ]
            //         )->id;

            //         if (!empty($request->tenaga_medis_id)) {
            //             for ($i=0; $i < count($request->tenaga_medis_id); $i++) { 
            //                 LogTindakanKaryawan::create(
            //                     [
            //                         'log_tindakan_id'   => $LogTindakanId,
            //                         'karyawan_id'       => $request->tenaga_medis_id[$i],
            //                         'sebagai'           => $request->sebagai[$i]
            //                     ]
            //                 );
            //             }
            //         }

            //         DB::commit();
            //         // all good
            //         $response = array(
            //             'status' => true,
            //             'message' => 'Update data sukses.',
            //             'note' => '',
            //         );
            //     } catch (\Exception $e) {
            //         DB::rollback();
            //         // something went wrong
            //         $response = array(
            //             'status' => false,
            //             'message' => 'Update data gagal.',
            //             'note' => $e->getMessage(),
            //         );
            //     }
            // }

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
                            'log_id'        => $logSpesialisId,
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
