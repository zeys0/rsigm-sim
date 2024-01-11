<?php

namespace App\Repositories;

use App\Condition;
use App\LogPendaftaran;
use App\SatuSehat;
use Ramsey\Uuid\Uuid;

class ConditionRepository
{
    public function createCondition(
        $data
    ){
        $pieces = explode("|",$data->category);

        $logPendaftaran = LogPendaftaran::where('id', $data->log_pendaftaran_id)->first();
        $logSatuSehat = SatuSehat::where('uuid', $logPendaftaran->uuid_satusehat)->first();
            return Condition::create([
                'log_satusehat_id' => $logSatuSehat->id,
                'uuid' => Uuid::uuid4()->toString(),
                'clinicalStatus_code' => strtolower($data->clinical_status),
                'clinicalStatus_display' => $data->clinical_status,
                'category_code' => $pieces[0],
                'category_display' => $pieces[1],
                'icd10_code' => isset($data->icd10kode) ? implode("",$data->icd10kode) : '',
                'icd10_display' => isset($data->icd10nama) ? implode("",$data->icd10nama) : '',
                'rank' => '1'
            ]
        );
    }

    public function updateCondition(
        $data
    ){
        $pieces = explode("|",$data->category);
        $logPendaftaran = LogPendaftaran::where('id', $data->log_pendaftaran_id)->first();
        $logSatuSehat = SatuSehat::where('uuid', $logPendaftaran->uuid_satusehat)->first();
        $condition = Condition::where('log_satusehat_id', $logSatuSehat->id)->update([
            'clinicalStatus_code' => strtolower($data->clinical_status),
            'clinicalStatus_display' => $data->clinical_status,
            'category_code' => $pieces[0],
            'category_display' => $pieces[1],
            'icd10_code' => isset($data->icd10kode) ? implode("",$data->icd10kode) : '',
            'icd10_display' => isset($data->icd10nama) ? implode("",$data->icd10nama) : '',
            'rank' => '1'
        ]);
    }
}
