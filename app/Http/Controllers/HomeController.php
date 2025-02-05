<?php

namespace App\Http\Controllers;

use App\AntreanOperasi;
use App\LogKontrol;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestMail;

class HomeController extends Controller
{
    public function index()
    {
        $data['kamar']  = DB::select(
            "SELECT kt.id, kt.`type`, kt.keterangan, COUNT(k.id) AS total, COUNT(lri.id) AS terpakai, (COUNT(k.id) - COUNT(lri.id)) AS tersedia
            FROM kamar_type kt
            INNER JOIN kamar k ON k.kamar_type_id=kt.id
            LEFT JOIN log_rawat_inap lri ON lri.kamar_id=k.id AND lri.`status`='Ready'
            WHERE kt.deleted_at IS NULL
            GROUP BY kt.id, kt.`type`, kt.keterangan
            ORDER BY kt.keterangan;"
        );
        $awal = date('Y-m-d');
        $akhir = date("Y-m-d", strtotime("$awal +1 month"));
        $data['antreanOperasi'] = AntreanOperasi::query()
            ->where('tanggaloperasi', '>=', $awal)
            ->where('tanggaloperasi', '<=', $akhir)
            ->orderBy('tanggaloperasi')
            ->limit(10)
            ->get();


        $data['listPenyakit'] = DB::select(
            "SELECT count(a.diagnosa_id) as jumlah, c.diagnosa as diagnosa, c.kode_diagnosa as kode FROM log_odontogram_detail a
            INNER JOIN log_odontogram b ON a.log_odontogram_id = b.id
            RIGHT JOIN master_diagnosa c ON a.diagnosa_id = c.id WHERE b.keterangan = 'Odontogram' GROUP BY diagnosa, kode ORDER BY jumlah DESC
            LIMIT 10;"
        );
        return view('dashboard', $data);
    }

    public function home()
    {
        if (Auth::check()) {
            return redirect(Auth::user()->users_groups->users_groups_menu_default->users_menu->menu_link);
        } else {
            return view('auth.login');
        }
    }

    public function listRencanaKontrol()
    {
        $data = LogKontrol::where('tanggal_rencana_kontrol', '>=', date('Y-m-d'))
            ->with(['dokter', 'unit', 'pasien']);

        return DataTables::of($data)
            ->addColumn(
                'tanggal',
                function ($data) {
                    return date('d-m-Y', strtotime($data->tanggal_rencana_kontrol));
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function testMail()
    {
        $recipient = 'm.choeroni1988@gmail.com'; // Ganti dengan email tujuan
        Mail::to($recipient)->send(new TestMail($recipient));
        return "Email berhasil dikirim ke $recipient";
    }
}
