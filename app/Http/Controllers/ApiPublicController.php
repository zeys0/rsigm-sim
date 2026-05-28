<?php

namespace App\Http\Controllers;

use App\Pasien;
use Illuminate\Http\Request;
use DB;

class ApiPublicController extends Controller
{
    public function ketersediaanRuangan(Request $request)
    {
        $dataRuangan    = DB::select(
            "SELECT a.`type`,b.nomor,IFNULL(c.`status`,'Tersedia') as status_ketersediaan FROM kamar_type a
            INNER JOIN kamar b ON a.id=b.kamar_type_id
            LEFT JOIN log_rekam_medis c ON b.id=c.kamar_id AND c.`status`='Ready'
                AND c.tipe='Rawat Inap' AND c.deleted_at IS NULL;"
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
            LEFT JOIN log_rekam_medis c ON b.id=c.kamar_id AND c.`status`='Ready'
                AND c.tipe='Rawat Inap' AND c.deleted_at IS NULL
            WHERE a.deleted_at IS NULL
            GROUP BY a.`type`;"
        );

        return view('foto_kamar', $data);
    }

    public function getDataPasien(Request $request)
    {
        $cari = $request->q;
        $page = isset($request->page) ? $request->page : 30;
        $data = DB::select(
            "SELECT id, nama as `text`, nomor_rm, nama, alamat
            FROM pasien
            WHERE pasien_type!='pasien_luar' AND ( UPPER(nomor_rm) LIKE '%$cari%' OR UPPER(nama) LIKE '%$cari%')
                AND deleted_at IS NULL
            ORDER BY nama, nomor_rm
            LIMIT $page;"
        );

        return response()->json(
            array(
                'total_count' => count($data),
                'incomplete_results' => true,
                'items' => $data,
            )
        );
    }

    public function getPasienByNIK(Request $request)
    {
        $pasien = Pasien::where('ktp', $request->nik)->first(['nomor_rm', 'nama', 'telp']);

        if(empty($pasien)) {
            $res = [
                "status" => false,
                "message" => "Data pasien tidak ditemukan",
                "data" => null
            ];
        } else {
            $res = [
                "status" => true,
                "message" => "Ok",
                "data" => [
                    "nik"  => $request->nik,
                    "nama" => $pasien->nama,
                    "norm" => $pasien->nomor_rm,
                    "nohp" => $pasien->telp
                ]
            ];
        }

        return $res;
    }
}
