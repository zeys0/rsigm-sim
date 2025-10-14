<?php

namespace App\Repositories;

use App\Observation;
use App\LogPendaftaran;
use App\SatuSehat;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;

class ObservationRepository
{
    public function create(string $type, string $value, string $status, int $log_pendaftaran_id )
    {
        $logPendaftaran = LogPendaftaran::where('id', $log_pendaftaran_id)->first();
        $logSatuSehat = SatuSehat::where('uuid', $logPendaftaran->uuid_satusehat)->first();

        try {
            DB::beginTransaction();
            Observation::create([
                'log_satusehat_id' => $logSatuSehat->id,
                'uuid' => Uuid::uuid4()->toString(),
                'type' => $type,
                'value' => $value,
                'status' => $status
            ]);
            DB::commit();
        } catch (\Exception $err) {
            DB::rollBack();
        }
    }
}
