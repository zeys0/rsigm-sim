<?php

namespace App\Repositories;

use App\LogIcd9;
use App\MasterIcd9;
use Illuminate\Support\Facades\DB;

class IcdRepository
{
    public function getIcd9List()
    {
        return MasterIcd9::get();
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
                            'tipe_icd9' => 'sekunder'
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
