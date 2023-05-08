<?php

namespace App\Repositories;

use App\LogIcd10;
use App\LogIcd9;
use App\MasterIcd10;
use App\MasterIcd9;
use Illuminate\Support\Facades\DB;

class IcdRepository
{
    public function getIcd9List()
    {
        return MasterIcd9::get();
    }

    public function getIcd10List()
    {
        return MasterIcd10::get();
    }

    public function saveLogIcd($request)
    {
        $this->saveLogIcd9($request);
        $this->saveLogIcd10($request);
    }

    public function saveLogIcd9($request)
    {
        try {
            DB::beginTransaction();
            if (isset($request->icd9id) && count($request->icd9id) > 0) {
                LogIcd9::where('log_pendaftaran_id', $request->log_pendaftaran_id)->delete();
                for ($index = 0; $index < count($request->icd9id); $index++) {
                    LogIcd9::create(
                        [
                            'log_pendaftaran_id' => $request->log_pendaftaran_id,
                            'icd9_id' => $request->icd9id[$index],
                            'kode_icd9' => $request->icd9kode[$index],
                            'nama_icd9' => $request->icd9nama[$index],
                        ]
                    );
                }
            }
            DB::commit();
        } catch (\Exception $err) {
            DB::rollBack();
        }
    }

    public function saveLogIcd10($request)
    {
        try {
            DB::beginTransaction();
            if (isset($request->icd10id) && count($request->icd10id) > 0) {
                LogIcd10::where('log_pendaftaran_id', $request->log_pendaftaran_id)->delete();
                for ($index = 0; $index < count($request->icd10id); $index++) {
                    LogIcd10::create(
                        [
                            'log_pendaftaran_id' => $request->log_pendaftaran_id,
                            'icd10_id' => $request->icd10id[$index],
                            'kode_icd10' => $request->icd10kode[$index],
                            'nama_icd10' => $request->icd10nama[$index],
                            'tipe_icd10' => $request->icd10tipe[$index],
                        ]
                    );
                }
            }
            DB::commit();
        } catch (\Exception $err) {
            DB::rollBack();
        }
    }
}
