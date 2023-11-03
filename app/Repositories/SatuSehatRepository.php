<?php

namespace App\Repositories;

use App\SatuSehat;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SatuSehatRepository
{
    public function createLogSatuSehat(
        $idNakes,
        $namaNakes,
        $idPasien,
        $namaPasien
    )
    {
        return SatuSehat::create(
            [
                'id_satusehat_pasien' => $idPasien,
                'nama_pasien' => $namaPasien,
                'id_satusehat_nakes' => $idNakes,
                'nama_nakes' => $namaNakes
            ]
        );
    }
}
