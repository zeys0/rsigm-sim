<?php

namespace App\Repositories;

use App\MasterUnit;
use Illuminate\Http\Request;

class MasterUnitRepository
{
    public function getAllUnit()
    {
        return MasterUnit::where('unit', '!=', 'Klinik Integrasi')->get();
    }

    public function getAllUnitAsOptions()
    {
        $optionsMapper = function ($unit) {
            return [
                'value' => $unit['id'],
                'label' => $unit['unit'],
            ];
        };
        return array_map($optionsMapper, $this->getAllUnit()->toArray());
    }

    public function getNameByID(int $id): string
    {
        $data = MasterUnit::where('id', '=', $id)->first();
        return $data ? $data->unit : '';
    }
}
