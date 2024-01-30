<?php

namespace App\Repositories;

use App\Condition;
use App\LogPendaftaran;
use App\SatuSehat;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;

class ConditionRepository
{
    public function createCondition($data){

        $pieces = explode("|",$data->category);
        $logPendaftaran = LogPendaftaran::where('id', $data->log_pendaftaran_id)->first();
        $logSatuSehat = SatuSehat::where('uuid', $logPendaftaran->uuid_satusehat)->first();

        try{
            $rank = 1;
            DB::beginTransaction();
            if (isset($data->icd10id) && count($data->icd10id) > 0) {
                for($i = 0; $i < count($data->icd10id); $i++){
                    Condition::create([
                        'log_satusehat_id' => $logSatuSehat->id,
                        'uuid' => Uuid::uuid4()->toString(),
                        'clinicalStatus_code' => strtolower($data->clinical_status),
                        'clinicalStatus_display' => $data->clinical_status,
                        'category_code' => $pieces[0],
                        'category_display' => $pieces[1],
                        'icd10_code' => $data->icd10kode[$i],
                        'icd10_display' => $data->icd10nama[$i],
                        'rank' => $rank++
                    ]);
                }
            }
            DB::commit();
        } catch(\Exception $err){
            DB::rollBack();
        }
    }
}
