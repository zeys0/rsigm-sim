<?php

namespace App\Repositories;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\LogTindakan;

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
}