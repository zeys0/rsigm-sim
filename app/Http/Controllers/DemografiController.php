<?php

namespace App\Http\Controllers;

use App\LogOralScreening;
use App\Pasien;
use Illuminate\Http\Request;
use DB;

class DemografiController extends Controller
{
    public function index()
    {
        return view('pages.demografi.index_demografi');
    }

    public function getSebaranJenisKelamin(Request $request)
    {
        if (isset($request->type) && $request->type == 'all') {
            $data = Pasien::select(DB::raw("count(kelamin) as total, kelamin as label"))
                ->groupby('kelamin')
                ->get()->toarray();
        } else {
            $data = Pasien::select(DB::raw("count(kelamin) as total, kelamin as label"))
                ->where('created_at', '>=', date('Y-m-d', strtotime($request->awal)) . ' 00:00:00')
                ->where('created_at', '<=', date('Y-m-d', strtotime($request->akhir)) . ' 23:59:00')
                ->groupby('kelamin')
                ->get()->toarray();
        }

        
        return response()->json($data);
    }

    public function getSebaranTipePasien(Request $request)
    {
        if (isset($request->type) && $request->type == 'all') {
            $data = DB::select("select count(tipe_pasien) as total, count(kelamin) as total_jk, IFNULL(tipe_pasien, 'Lainnya') as label, kelamin as jk from pasien join log_oral_screening on log_oral_screening.pasien_id = pasien.id group by tipe_pasien, kelamin");
        } else {
            $awal = date('Y-m-d', strtotime($request->awal)) . ' 00:00:00';
            $akhir = date('Y-m-d', strtotime($request->akhir)) . ' 23:59:00';
            $data = DB::select("select count(tipe_pasien) as total, count(kelamin) as total_jk, IFNULL(tipe_pasien, 'Lainnya') as label, kelamin as jk from pasien join log_oral_screening on log_oral_screening.pasien_id = pasien.id where date(pasien.created_at) >= '$awal' and date(pasien.created_at) <= '$akhir' group by tipe_pasien, kelamin");
        }

        
        return response()->json($data);
    }

    public function getSebaranUsiaPasien(Request $request)
    {
        if (isset($request->type) && $request->type == 'all') {
            $data = DB::select("select TIMESTAMPDIFF(YEAR,tanggal_lahir,CURDATE()) AS label, count(TIMESTAMPDIFF(YEAR,tanggal_lahir,CURDATE())) as total, kelamin as jk from pasien group by (TIMESTAMPDIFF(YEAR,tanggal_lahir,CURDATE())), kelamin");
        } else {
            $awal = date('Y-m-d', strtotime($request->awal)) . ' 00:00:00';
            $akhir = date('Y-m-d', strtotime($request->akhir)) . ' 23:59:00';
            $data = DB::select("select TIMESTAMPDIFF(YEAR,tanggal_lahir,CURDATE()) AS label, count(TIMESTAMPDIFF(YEAR,tanggal_lahir,CURDATE())) as total, kelamin as jk from pasien where date(created_at) >= '$awal' and date(created_at) <= '$akhir' group by (TIMESTAMPDIFF(YEAR,tanggal_lahir,CURDATE())), kelamin");
        }
        
        return response()->json($data);
    }

    public function getSebaranPendidikanPasien(Request $request)
    {
        if (isset($request->type) && $request->type == 'all') {
            $data = DB::select("select count(pasien_pendidikan.pendidikan) as total, pasien_pendidikan.pendidikan as label, kelamin as jk from pasien join pasien_pendidikan on pasien_pendidikan.id = pasien.pendidikan_id group by pendidikan_id, pendidikan, kelamin");
        } else {
            $awal = date('Y-m-d', strtotime($request->awal)) . ' 00:00:00';
            $akhir = date('Y-m-d', strtotime($request->akhir)) . ' 23:59:00';
            $data = DB::select("select count(pasien_pendidikan.pendidikan) as total, pasien_pendidikan.pendidikan as label, kelamin as jk from pasien join pasien_pendidikan on pasien_pendidikan.id = pasien.pendidikan_id where date(pasien.created_at) >= '$awal' and date(pasien.created_at) <= '$akhir' group by pendidikan_id, pendidikan, kelamin");
        }

        return response()->json($data);
    }

    public function getSebaranPekerjaanPasien(Request $request)
    {
        if (isset($request->type) && $request->type == 'all') {
            $data = DB::select("select count(pasien_pekerjaan.pekerjaan) as total, pasien_pekerjaan.pekerjaan as label, kelamin as jk from pasien join pasien_pekerjaan on pasien_pekerjaan.id = pasien.pekerjaan_id group by pekerjaan_id, pasien_pekerjaan.pekerjaan, kelamin");
        } else {
            $awal = date('Y-m-d', strtotime($request->awal)) . ' 00:00:00';
            $akhir = date('Y-m-d', strtotime($request->akhir)) . ' 23:59:00';
            $data = DB::select("select count(pasien_pekerjaan.pekerjaan) as total, pasien_pekerjaan.pekerjaan as label, kelamin as jk from pasien join pasien_pekerjaan on pasien_pekerjaan.id = pasien.pekerjaan_id where date(pasien.created_at) >= '$awal' and date(pasien.created_at) <= '$akhir' group by pekerjaan_id, pasien_pekerjaan.pekerjaan, kelamin");
        }

        return response()->json($data);
    }
}
