<?php

namespace App\Repositories;

use App\MedicationRequest;
use App\Medication;
use App\LogPendaftaran;
use App\SatuSehat;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;

class MedicationRequestRepository
{

    public function createForLogResep(int $logResepId, int $idPendaftaran)
    {
        $logPendaftaran = LogPendaftaran::where('id', $idPendaftaran)->first();

        if (!$logPendaftaran || empty($logPendaftaran->uuid_satusehat)) {
            return; 
        }

        $logSatuSehat = SatuSehat::where('uuid', $logPendaftaran->uuid_satusehat)->first();

        if (!$logSatuSehat) {
            return;
        }

        try {
            DB::beginTransaction();

            $itemTunggal = DB::table('log_resep_detail')
                ->where('log_resep_id', $logResepId)
                ->whereNull('deleted_at')
                ->whereNull('racikan_reference')
                ->whereNotNull('obat_id') 
                ->pluck('id');

            foreach ($itemTunggal as $detailId) {
                $this->createIfNotExists($logSatuSehat->id, $detailId);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }

    protected function createIfNotExists(int $logSatuSehatId, int $logResepDetailId)
    {
        $exists = MedicationRequest::where('log_resep_detail_id', $logResepDetailId)->exists();

        if ($exists) {
            return;
        }

        $medicationUuid = Uuid::uuid4()->toString();

        // Simpan Medication lokal 
        Medication::create([
            'log_satusehat_id'    => $logSatuSehatId,
            'log_resep_detail_id' => $logResepDetailId,
            'uuid'                => $medicationUuid,
        ]);

        // Simpan MedicationRequest dengan referensi ke medication_uuid di atas
        MedicationRequest::create([
            'log_satusehat_id'    => $logSatuSehatId,
            'log_resep_detail_id' => $logResepDetailId,
            'uuid'                => Uuid::uuid4()->toString(),
            'medication_uuid'     => $medicationUuid, 
            'status'              => 'active',
        ]);
    }
}