<?php

namespace App\Services;

use DB;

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
}
