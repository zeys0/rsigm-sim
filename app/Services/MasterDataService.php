<?php

namespace App\Services;

use DB;
use App\MasterObat;

class MasterDataService
{
    public function getSisiGigi()
    {
        return DB::select("SELECT * FROM master_sisi_gigi");
    }

    public function getDiagnosaGigi()
    {
        return DB::select("SELECT * FROM default_diagnosis_gigi");
    }

    public function getTindakanGigi()
    {
        return DB::select("SELECT * FROM default_terapi_gigi");
    }

    public function getTindakan(String $logType, int $masterTaridId)
    {
        // return DB::select("SELECT * FROM master_tindakan WHERE type='$logType' AND deleted_at IS NULL ORDER BY tindakan DESC");
        // return DB::select("SELECT * FROM master_tindakan WHERE deleted_at IS NULL ORDER BY tindakan DESC");
        return DB::select("SELECT a.* FROM master_tindakan a INNER JOIN master_tarif b ON a.id=b.tindakan_id WHERE b.tarif_jenis_id=$masterTaridId");
        // return DB::select("SELECT * FROM master_tindakan");
    }

    public function getDiagnosa($logType)
    {
        return DB::select("SELECT * FROM master_diagnosa WHERE deleted_at IS NULL ORDER BY diagnosa;");
        // return DB::select("SELECT * FROM master_diagnosa WHERE log_type='$logType' AND deleted_at IS NULL ORDER BY diagnosa DESC");
    }

    public function getObat()
    {
        return MasterObat::all();
    }

}
