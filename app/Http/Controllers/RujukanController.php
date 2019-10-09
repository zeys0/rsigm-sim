<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Rujukan;
use Auth;
use Doctrine\DBAL\Types\BigIntType;

class RujukanController extends Controller
{

    public function create(BigIntType $riwayat_asal_id, BigIntType $riwayat_rujukan_id, BigIntType $dokter_id, text $description)
    {
        $rujukanId  = Rujukan::create(
            [
                'riwayat_pasien_asal_id'    => $riwayat_asal_id,
                'riwayat_pasien_rujukan_id' => $riwayat_rujukan_id,
                'dokter_id'                 => $dokter_id,
                'created_by'                => Auth::user()->id,
                'description'               => $description
            ]
        )->id;

        if ($rujukanId) {
            return $rujukanId;
        } else {
            return 0;
        }
    }
}
