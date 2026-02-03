<?php

namespace App\Repositories;

use App\Composition;
use App\LogPendaftaran;
use App\SatuSehat;
use Ramsey\Uuid\Uuid;

class CompositionRepository
{
    public function create(string $text_diet, string $status_text_diet, string $status, int $log_pendaftaran_id )
    {
        $logPendaftaran = LogPendaftaran::where('id', $log_pendaftaran_id)->first();
        $logSatuSehat = SatuSehat::where('uuid', $logPendaftaran->uuid_satusehat)->first();
        if ($logSatuSehat != null) {
            Composition::where('log_satusehat_id', $logSatuSehat->id)
                ->delete();

            $conmpositionCreated = Composition::create([
                'log_satusehat_id' => $logSatuSehat->id,
                'uuid' => Uuid::uuid4()->toString(),
                'status' => $status,
                'status_text_diet' => $status_text_diet,
                'text_diet' => $text_diet,
            ]);

            if ($conmpositionCreated) {
                return true;
            }
        }

        return false;
    }
}
