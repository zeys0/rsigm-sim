<?php

namespace App\Repositories;

use App\MasterObat;
use DB;
use Illuminate\Http\Request;

class MasterObatRepository
{
    public function getAllObat()
    {
        return MasterObat::all();
    }

    public function getAllObatAsOptions()
    {
        $optionsMapper = function ($obat) {
            return [
                'value' => $obat['id'],
                'label' => $obat['nama_obat'],
                'data-harga' => $obat['harga_jual'],
            ];
        };
        return array_map($optionsMapper, $this->getAllObat()->toArray());
    }
}