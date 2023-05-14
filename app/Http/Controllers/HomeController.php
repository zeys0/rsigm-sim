<?php

namespace App\Http\Controllers;

use App\LogKontrol;
use Illuminate\Http\Request;
use App\Pasien;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class HomeController extends Controller
{
    public function index()
    {
        $data['kamar']  = DB::select(
            "SELECT a.`type`,b.nomor,IFNULL(c.`status`,'Tersedia') as status_ketersediaan FROM kamar_type a
            INNER JOIN kamar b ON a.id=b.kamar_type_id
            LEFT JOIN log_rawat_inap c ON b.id=c.kamar_id AND c.`status`='Ready'
            ORDER BY a.`type`,b.nomor;"
        );

        $data['listPenyakit'] = DB::select(
            "SELECT count(a.diagnosa_id) as jumlah, c.diagnosa as diagnosa, c.kode_diagnosa as kode FROM log_odontogram_detail a
            INNER JOIN log_odontogram b ON a.log_odontogram_id = b.id
            RIGHT JOIN master_diagnosa c ON a.diagnosa_id = c.id WHERE b.keterangan = 'Odontogram' GROUP BY diagnosa, kode ORDER BY jumlah DESC
            LIMIT 10;"
        );
        return view('dashboard', $data);
    }

    public function testForm(Request $request)
    {
        $data['pasien'] = Pasien::where('id', '=', $request->id)->first();

        return view('pages.pasien.form_kunjungan_pasien', $data);
    }

    public function home()
    {
        if (Auth::check()) {
            return redirect(Auth::user()->users_groups->users_groups_menu_default->users_menu->menu_link);
        } else {
            return view('auth.login');
        }
    }

    public function listRencanaKontrol(Request $request)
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
}
