<?php

namespace App\Repositories;

use App\Condition;
use Ramsey\Uuid\Uuid;

class ConditionRepository
{
    public function createCondition(
        $data
    ){
        // dd($data->all());
            return Condition::create([
                'log_satusehat_id' => '1',
                'uuid' => Uuid::uuid4()->toString(),
                'clinicalStatus_code' => strtolower($data->clinical_status),
                'clinicalStatus_display' => $data->clinical_status,
                'category_code' => 'encounter-diagnosis',
                'category_display' => 'Encounter Diagnosis',
                'icd10_code' => json_encode($data->icd10kode),
                'icd10_display' => json_encode($data->icd10nama),
                'rank' => '1'
            ]
        );
    }
}
