<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Rujukan;
use Auth;
use Doctrine\DBAL\Types\BigIntType;

class RujukanController extends Controller
{

    public function create(Request $request)
    {
        $rujukanId  = Rujukan::create(
            [
                'riwayat_pasien_asal_id'    => $request->riwayat_asal_id,
                'riwayat_pasien_rujukan_id' => $request->riwayat_rujukan_id,
                'dokter_id'                 => $request->dokter_id,
                'created_by'                => Auth::user()->id,
                'description'               => $request->description
            ]
        )->id;

        if ($rujukanId) {
            return $rujukanId;
        } else {
            return 0;
        }
    }
}
