<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\MasterObat;
use App\MasterBahan;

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

    public function getTindakan($logType, $masterTaridId)
    {
        // TODO: caranya coding masih hardcode, harusnya bisa lebih flexible (dinamis)
        if ($masterTaridId=='1') {
            return cache()->remember('master_tindakan_1', now()->addHours(24), function() {
                return DB::select("SELECT a.* FROM master_tindakan a INNER JOIN master_tarif b ON a.id=b.tindakan_id WHERE b.tarif_jenis_id=1 AND a.deleted_at IS NULL ORDER BY a.tindakan;");
            });
        } elseif ($masterTaridId=='2') {
            return cache()->remember('master_tindakan_2', now()->addHours(24), function() {
                return DB::select("SELECT a.* FROM master_tindakan a INNER JOIN master_tarif b ON a.id=b.tindakan_id WHERE b.tarif_jenis_id=2 AND a.deleted_at IS NULL ORDER BY a.tindakan;");
            });
        } else {
            return cache()->remember('master_tindakan_other', now()->addHours(24), function() {
                return DB::select("SELECT * FROM master_tindakan WHERE deleted_at IS NULL ORDER BY tindakan ASC;");
            });
        }
    }

    public function getDiagnosa($logType)
    {
        return cache()->remember('get_diagnosa', now()->addHours(24), function() {
            return DB::select("SELECT * FROM master_diagnosa WHERE deleted_at IS NULL ORDER BY diagnosa;");
        });
    }

    public function select2Diagnosa($logType)
    {
        return cache()->remember('get_diagnosa', now()->addHours(24), function() {
            return DB::select("SELECT * FROM master_diagnosa WHERE deleted_at IS NULL ORDER BY diagnosa;");
        });
    }

    public function getBahan()
    {
        return MasterBahan::all();
    }

    public function getObat()
    {
        return MasterObat::all();
    }

}
