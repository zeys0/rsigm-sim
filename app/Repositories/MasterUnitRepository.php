<?php

namespace App\Repositories;

use App\MasterUnit; 
use Illuminate\Http\Request;

class MasterUnitRepository
{
    public function getAllUnit()
    {
        return MasterUnit::all();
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
}