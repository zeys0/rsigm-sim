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

    public function getTindakan($logType)
    {
        return DB::select("SELECT * FROM master_tindakan WHERE type='$logType' AND deleted_at IS NULL ORDER BY tindakan DESC");
    }

    public function getDiagnosa($logType)
    {
        return DB::select("SELECT * FROM master_diagnosa WHERE deleted_at IS NULL ORDER BY diagnosa;");
        // return DB::select("SELECT * FROM master_diagnosa WHERE log_type='$logType' AND deleted_at IS NULL ORDER BY diagnosa DESC");
    }

    public function getObat()
    {
        return MasterObat::all();
        // return DB::select("SELECT * FROM master_diagnosa WHERE log_type='$logType' AND deleted_at IS NULL ORDER BY diagnosa DESC");
    }
}
