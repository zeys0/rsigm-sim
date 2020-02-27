<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class ApiPublicController extends Controller
{
    public function ketersediaanRuangan(Request $request)
    {
        $dataRuangan    = DB::select(
            "SELECT a.`type`,b.nomor,IFNULL(c.`status`,'Tersedia') as status_ketersediaan FROM kamar_type a 
            INNER JOIN kamar b ON a.id=b.kamar_type_id
            LEFT JOIN log_rawat_inap c ON b.id=c.kamar_id AND c.`status`='Ready';"
        );

        return response()->json($dataRuangan);
    }
}
