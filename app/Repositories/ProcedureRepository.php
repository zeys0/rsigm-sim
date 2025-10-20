<?php

namespace App\Repositories;

use App\Procedure;
use App\LogPendaftaran;
use App\SatuSehat;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;

class ProcedureRepository
{
    public function create(string $status, int $log_pendaftaran_id )
    {
        $logPendaftaran = LogPendaftaran::where('id', $log_pendaftaran_id)->first();
        $logSatuSehat = SatuSehat::where('uuid', $logPendaftaran->uuid_satusehat)->first();

        try {
            DB::beginTransaction();
            Procedure::create([
                'log_satusehat_id' => $logSatuSehat->id,
                'uuid' => Uuid::uuid4()->toString(),
                'status' => $status
            ]);
            DB::commit();
        } catch (\Exception $err) {
            DB::rollBack();
        }
    }
}
