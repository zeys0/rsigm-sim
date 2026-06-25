<?php

namespace App\Repositories;

use App\MedicationDispense;
use App\LogPendaftaran;
use App\SatuSehat;
use App\LogFarmasi;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;

class MedicationDispenseRepository
{
    
    public function createForLogFarmasi(int $logFarmasiId)
    {
        $logFarmasi = LogFarmasi::where('id', $logFarmasiId)->first();

        if (!$logFarmasi) {
            return;
        }

        $logPendaftaran = LogPendaftaran::where('id', $logFarmasi->log_pendaftaran_id)->first();

        if (!$logPendaftaran || empty($logPendaftaran->uuid_satusehat)) {
            return;
        }

        $logSatuSehat = SatuSehat::where('uuid', $logPendaftaran->uuid_satusehat)->first();

        if (!$logSatuSehat) {
            return;
        }

        try {
            DB::beginTransaction();

            $details = DB::table('log_farmasi_detail')
                ->where('log_farmasi_id', $logFarmasiId)
                ->whereNull('deleted_at')
                ->whereNull('racikan_reference')
                ->whereNotNull('obat_id')
                ->pluck('id');

            foreach ($details as $detailId) {
                $exists = MedicationDispense::where('log_farmasi_detail_id', $detailId)->exists();

                if ($exists) {
                    continue;
                }

                MedicationDispense::create([
                    'log_satusehat_id'       => $logSatuSehat->id,
                    'log_farmasi_detail_id'  => $detailId,
                    'uuid'                   => Uuid::uuid4()->toString(),
                    'status'                 => 'completed',
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }
}