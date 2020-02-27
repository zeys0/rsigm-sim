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

    public function fotoRuanganRawatInap(Request $request) 
    {
        // $data['kamar']    = DB::select(
        //     "SELECT a.`type`,b.nomor,COUNT(b.nomor) AS ketersediaan FROM kamar_type a 
        //     INNER JOIN kamar b ON a.id=b.kamar_type_id 
        //     WHERE b.id NOT IN (SELECT kamar_id FROM log_rawat_inap WHERE `status`='Ready' AND kamar_id<>NULL)
        //     GROUP BY a.`type`,b.`nomor`"
        // );
        
        $data['kamar']    = DB::select(
            "SELECT a.`type`,SUM(IF(c.`status`='Ready',1,0)) AS terisi, COUNT(a.`type`) AS total 
            FROM kamar_type a 
            INNER JOIN kamar b ON a.id=b.kamar_type_id 
            LEFT JOIN log_rawat_inap c ON b.id=c.kamar_id AND c.`status`='Ready' 
            WHERE a.deleted_at IS NULL
            GROUP BY a.`type`;"
        );
        // dd($data);

        return view('foto_kamar', $data);
    }
}
