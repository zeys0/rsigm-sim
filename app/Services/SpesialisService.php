<?php

namespace App\Services;

use App\Helpers\CustomHelpers;
use App\Models\StatusTransaksi;
use App\LogSpesialis;
use App\LogResep;
use App\LogFarmasi; 
use App\LogResepDetail;
use App\LogFarmasiDetail;
use App\MasterTarif;
use App\LogOdontogram;
use App\LogOdontogramDetail;
use App\LogTindakan;
use App\LogTindakanKaryawan;
use App\Repositories\LogSpesialisRepository;
use App\RiwayatPasien;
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
            if (!empty($request->tindakan_id)) {
                $masterTarif = MasterTarif::where('tindakan_id', $request->tindakan_id)
                    ->where('tarif_jenis_id', 2)
                    ->first();

                if ($masterTarif == null) {
                    $response = array(
                        'status' => false,
                        'message' => 'Jenis Tarif masih kosong, Harap isi tarif sesuai Jenis Tindakan' ,
                        'note' => ''
                    );
                } else {
                    $LogTindakanId = LogTindakan::create(
                        [
                            'log_type'          => 'Spesialis',
                            'log_table'         => 'log_spesialist',
                            'log_id'            => $request->spesialis_id,
                            'pasien_id'         => $request->pasien_id,
                            'tindakan_id'       => $request->tindakan_id,
                            'tarif_jenis_id'    => 2,
                            'keterangan'        => $request->keterangan_tindakan,
                            'kode_tindakan'     => $masterTarif->masterTindakan->kode_tindakan, 
                            'nama_tindakan'     => $masterTarif->masterTindakan->tindakan, 
                            'nama_tarif_jenis'  => $masterTarif->jenisTarif->nama_tarif_jenis,
                            'fixed_cost'        => $masterTarif->fixed_cost,
                            'variable_cost'     => $masterTarif->variable_cost ,
                            'total_cost'        => $masterTarif->total_cost,  
                            'laba'              => $masterTarif->laba, 
                            'harga_jual'        => $masterTarif->harga_jual, 
                            'jasa_medis'        => $masterTarif->jasa_medis,  
                            'tarif'             => $masterTarif->tarif,
                            'tarif_pembulatan'  => $masterTarif->tarif_pembulatan, 
                            'user_id'           => Auth::user()->id
                        ]
                    )->id;

                    if (!empty($request->tenaga_medis_id)) {
                        for ($i=0; $i < count($request->tenaga_medis_id); $i++) { 
                            LogTindakanKaryawan::create(
                                [
                                    'log_tindakan_id'   => $LogTindakanId,
                                    'karyawan_id'       => $request->tenaga_medis_id[$i],
                                    'sebagai'           => $request->sebagai[$i]
                                ]
                            );
                        }
                    }


                    // simpan data total cost
                    $total_cost = LogTindakan::where('log_type', '=', 'Spesialis')->where('log_id', '=', $spesialisId)->sum('tarif_pembulatan');
                    RiwayatPasien::where('log_pendaftaran_id', '=', $log_pendaftaran_id)
                        ->where('log_id', '=', $spesialisId)
                        ->update(
                            [
                                'total_cost' => $total_cost
                            ]
                        );
                }
            }

            //Simpan data odontogram
            if (isset($request->diagnosa_id)) {
                $posisiGigi     = $request->posisi_gigi;
                $diagnosaId     = $request->diagnosa_id;
    
                DB::delete(
                    "DELETE FROM log_odontogram_detail 
                    WHERE log_odontogram_id IN (
                        SELECT id FROM log_odontogram 
                        WHERE log_type='Spesialis' 
                        AND log_id=$request->spesialis_id
                        AND keterangan='Odontogram'
                    );
                    "
                );
    
                $logOdontogram = LogOdontogram::where('log_type', '=', 'Spesialis')
                    ->where('log_id', '=', $request->spesialis_id)
                    ->where('keterangan', '=', 'Odontogram')
                    ->first();
    
                if ($logOdontogram==null) {
                    $logOdontogramId = LogOdontogram::create(
                        [
                            'log_type'      => 'Spesialis',
                            'log_table'     => 'log_spesialis',
                            'log_id'        => $request->spesialis_id,
                            'keterangan'    => 'Odontogram',                      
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

            // Simpan data mukosa
            if (isset($request->keterangan_mukosa)) { 
                $mukosaNomor        = $request->mukosa_nomor;
                $keteranganMukosa   = $request->keterangan_mukosa;

                DB::delete(
                    "DELETE FROM log_odontogram_detail 
                    WHERE log_odontogram_id IN (
                        SELECT id FROM log_odontogram 
                        WHERE log_type='Spesialis' 
                        AND log_id=$request->spesialis_id
                        AND keterangan='Mukosa'
                    );
                    "
                );
    
                $logMukosa = LogOdontogram::where('log_type', '=', 'Spesialis')
                    ->where('log_id', '=', $request->spesialis_id)
                    ->where('keterangan', '=', 'Mukosa')
                    ->first();
                
                if ($logMukosa==null) {
                    $logMukosaId = LogOdontogram::create(
                        [
                            'log_type'      => 'Spesialis',
                            'log_table'     => 'log_spesialis',
                            'log_id'        => $request->spesialis_id,
                            'keterangan'    => 'Mukosa',                      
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
                'message'       => 'Simpan Data Sukses',
            );
        } catch (\Exception $e) {
            DB::rollback();
            $response   = array(
                'status'        => false,
                'message'       => 'Simpan Data Gagal',
            );
        }
        return response()->json($response);
    }
}
