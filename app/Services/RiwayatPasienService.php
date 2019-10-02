<?php

namespace App\Services;

use App\RiwayatPasien;
use DB;

class RiwayatPasienService
{
    public function createRiwayatPasien($pendaftaranId, $pasienId, $nomorRm, $type, $log, $logId, $referensi)
    {
        DB::beginTransaction();
        try {
            $riwayatPasienId = RiwayatPasien::create(
                [
                    'log_pendaftaran_id' => $pendaftaranId,
                    'pasien_id' => $pasienId,
                    'nomor_rm' => $nomorRm,
                    'log_type' => $type,
                    'log_table' => $log,
                    'log_id' => $logId,
                    'nomor_referensi' => $referensi,
                    'datetime' => date('Y-m-d H:i:s'),
                ]
            )->id;

            DB::commit();
            // all good
            $response = array(
                'status' => true,
                'message' => 'Create data sukses.',
                'note' => $riwayatPasienId,
            );
        } catch (\Exception $e) {
            DB::rollback();
            // something went wrong
            $response = array(
                'status' => false,
                'message' => 'Create data gagal.',
                'note' => $e->getMessage(),
            );
        }

        return $response;
    }
}
