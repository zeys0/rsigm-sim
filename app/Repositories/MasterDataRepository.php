<?php

namespace App\Repositories;

use App\MasterDepartemen;
use App\MasterDiagnosa;
use App\MasterTindakan;
use Illuminate\Http\Request;

class MasterDataRepository
{
    public function getAllDiagnosa()
    {
        return cache()->remember('all_diagnosa', now()->addHours(24), function() {
            return MasterDiagnosa::all();
        });
    }

    public function getAllDiagAsOptions()
    {
        $optionsMapper = function ($diagnosa) {
            return [
                'value' => $diagnosa['id'],
                'label' => $diagnosa['diagnosa'],
            ];
        };
        return array_map($optionsMapper, $this->getAllDiagnosa()->toArray());
    }

    public function getAllTindakan()
    {
        return cache()->remember('all_tindakan', now()->addHours(24), function() {
            return MasterTindakan::all();
        });
    }

    public function getAllTindakanAsOptions()
    {
        $optionsMapper = function ($tindakan) {
            return [
                'value' => $tindakan['id'],
                'label' => $tindakan['tindakan'],
            ];
        };
        return array_map($optionsMapper, $this->getAllTindakan()->toArray());
    }

    public function getAllDepartments()
    {
        return MasterDepartemen::all();
    }

    public function getAllDepartmentsAsOptions()
    {
        $optionsMapper = function ($departemen) {
            return [
                'value' => $departemen['id'],
                'label' => $departemen['nama']
            ];
        };

        return array_map($optionsMapper, $this->getAllDepartments()->toArray());
    }
}
