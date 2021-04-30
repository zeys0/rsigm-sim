<?php

namespace App\Repositories;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Users;
use App\LogTindakan;
use App\LogTindakanKaryawan;
use App\MasterTarif;
use App\MasterSpesialisTindakan;

class LogTindakanRepository
{
    public function insertTindakan($dataTindakan ,$masterTarif, $tarif_jenis_id)
    {
        
        try {
            DB::beginTransaction();
            $LogTindakanId  = LogTindakan::create(
                [ 
                    'log_pendaftaran_id' => $dataTindakan['log_pendaftaran_id'],
                    'log_type'          => 'Radiologi',
                    'log_table'         => 'log_radiologi',
                    'tindakan_id'       => $dataTindakan['tindakan_id'],
                    'log_id'            => $dataTindakan['log_id'],
                    'pasien_id'         => $dataTindakan['pasien_id'],
                    'tarif_jenis_id'    => $tarif_jenis_id,
                    'keterangan'        => $dataTindakan['keterangan_tindakan'],
                    'kode_tindakan'     => $masterTarif->kode_tindakan, 
                    'nama_tindakan'     => $masterTarif->tindakan, 
                    'nama_tarif_jenis'  => $masterTarif->nama_tarif_jenis,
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
            );

            $response = array(
                'status' => true,
                'message' => 'insert data sukses.',
                'note' => '',
            );

        } catch (\Exception $e) {
            DB::rollback();

            // something went wrong
            $response = array(
                'status' => false,
                'message' => 'insert data gagal.',
                'note' => $e->getMessage(),
            );
        }

        return $response;
    }

    public function simpanTindakan($request)
    {
        DB::beginTransaction();
        try {
            $dokterCheck = Users::where('id', $request->tenaga_medis_id)->value('spesialis_id');
            if ($request->unit_id == '13') {
                $jenisTarif = 2;
                $masterTarif = MasterTarif::where('tindakan_id', $request->tindakan_id)
                ->where('tarif_jenis_id', $jenisTarif) //2 adalah tarif spesialis
                ->with('masterTindakan')
                ->first();
            } else {
                if ($dokterCheck == null) {
                    $jenisTarif  = 1 ; 
                    $masterTarif = MasterTarif::where('tindakan_id', $request->tindakan_id)
                        ->where('tarif_jenis_id', $jenisTarif)
                        ->with('masterTindakan')->first();
                } else {
                    $listTindakan = MasterSpesialisTindakan::where('master_spesialis_id', $dokterCheck)->pluck('master_tindakan_id');
                    if ($listTindakan->contains($request->tindakan_id)) {
                        $jenisTarif  = 2;
                        $masterTarif = MasterTarif::where('tindakan_id', $request->tindakan_id)
                            ->where('tarif_jenis_id', $jenisTarif)
                            ->with('masterTindakan')->first();
                    } else {    
                        $jenisTarif  = 1 ; 
                        $masterTarif = MasterTarif::where('tindakan_id', $request->tindakan_id)
                        ->where('tarif_jenis_id', $jenisTarif)
                        ->with('masterTindakan')->first();
                    }
                }
            }

            if ($dokterCheck == null && $masterTarif == null) {
                return false;
            }

            $LogTindakanId = LogTindakan::create( 
                [
                    'log_type'          => 'Spesialis',
                    'log_table'         => 'log_spesialist',
                    'log_pendaftaran_id'=> $request->log_pendaftaran_id,
                    'log_id'            => $request->spesialis_id,
                    'pasien_id'         => $request->pasien_id,
                    'tindakan_id'       => $request->tindakan_id,
                    'tarif_jenis_id'    => $jenisTarif,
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

            // simpan data total cost
            $total_cost = LogTindakan::where('log_type', '=', 'Spesialis')->where('log_id', '=', $request->spesialis_id)->sum('tarif_pembulatan');
            RiwayatPasien::where('log_pendaftaran_id', '=', $request->log_pendaftaran_id)
                ->where('log_id', '=', $request->spesialis_id)
                ->update(
                    [
                        'total_cost' => $total_cost
                    ]
                );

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
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollback();
            return false;
        }
        
    }
}