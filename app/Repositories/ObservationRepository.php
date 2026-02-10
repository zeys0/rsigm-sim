<?php

namespace App\Repositories;

use App\Observation;
use App\LogPendaftaran;
use App\SatuSehat;
use Ramsey\Uuid\Uuid;

class ObservationRepository
{
    public function create(string $type, string $value, string $status, int $log_pendaftaran_id )
    {
        $logPendaftaran = LogPendaftaran::where('id', $log_pendaftaran_id)->first();
        $logSatuSehat = SatuSehat::where('uuid', $logPendaftaran->uuid_satusehat)->first();
        if ($logSatuSehat != null) {
            Observation::where('log_satusehat_id', $logSatuSehat->id)
                ->where('type', $type)
                ->delete();

            $observationCreated = Observation::create(
                [
                    'log_satusehat_id' => $logSatuSehat->id,
                    'uuid' => Uuid::uuid4()->toString(),
                    'type' => $type,
                    'value' => $value,
                    'status' => $status
                ]
            );

            if ($observationCreated) {
                return true;
            }
        }
        return false;
    }
}
