<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Session;
// use App\Karyawan;
// use App\Penjualan;
// use App\Meja;
// use App\Pemberitahuan;
// use DB;

class HomeController extends Controller {

  public function __construct() {
    $this->app      = array(
      "name"                  => "RSIGM Sultan Agung",
      "title"                 => "RSIGM Sultan Agung",
      "logintitle"            => "RSIGM Sultan Agung",
      "logindesc"             => "Silahkan login untuk mengakses aplikasi",
      "logintag"              => "",
      "release"               => "Version Beta 1.0.0",
      "ver"                   => "Version Beta 1.0.0",
      "modname"               => "",
      "moddesc"               => "",
      "copyright"             => "RSIGM Sultan Agung Web Apps",
      "dept"                  => "ICT - Dept",
      "statnav"               => "active",
      "companyname"           => "Rumah Sakit Islam Gigi dan Mulut<br>Sultan Agung Semarang",
      "companyaddr"           => "Jl. Raya Kaligawe KM.4 Semarang, Jawa Tengah",
      "companyinfo"           => "Telp.(024) 6581803, Email : rsigm@unissula.ac.id ",
      "ssoapp"                => "",
      "appid"                 => "",
      "tmpdir"                => "",
      "kd_cabang"             => "",
      "kd_div"                => "",
      "kepala_administrasi"   => "",
      "kepala_cabang"         => "",
      "admin_penjualan"       => ""
    );
    $this->middleware('jwt.auth');
  }
  
  public function index() {
    $data['data']  = $this->app;
    return view('blank', $data);
  }

  // public function admin() {
  // 	return view('dashboard.dashboard_admin');
  // }

  // public function cabang() {
  // 	return view('dashboard.dashboard_cabang');
  // }

  public function list_user(){
    $update 				= Karyawan::where('kode_karyawan', Session::get('kode_karyawan'))
                  ->update([
                    'status_login'	=>	'1',
                    'sess_time'		=> 	time(),
                    'sess_id'		=> 	session_id(),
                    'last_login'	=> 	date('Y-m-d H:i:s'),
                    'ip_login'		=> 	$_SERVER['REMOTE_ADDR']
                  ]);
    $time_check = time()-1200;
    $data['karyawan'] 		= Karyawan::with('jabatan:kode_jabatan,nama_jabatan')
                  ->with('cabang:kode_cabang,nama_cabang')
                  ->where('status_login','=','1')
                  ->where('sess_time','>', $time_check)
                  ->get();

    $pemberitahuan 			= Pemberitahuan::where('status_pemberitahuan', '=', '0')
                  ->where('kode_cabang_tujuan', '=', Session::get('kode_cabang'))
                  ->get();
    $list_pemberitahuan 	= '<li><ul class="menu">';
    foreach ($pemberitahuan as $pemberitahuan) {
      $list_pemberitahuan .= 	'<li>
                    <a href="' . url($pemberitahuan->link_pemberitahuan . '?kode=' . $pemberitahuan->kode_referensi) . '">
                      <div class="pull-left">
                        <i class="fa fa-retweet" style="font-size: 36px;"></i>
                      </div>
                      <h4>' . $pemberitahuan->jenis_transaksi . '</h4>
                      <p><b>#' . $pemberitahuan->kode_referensi . '</b></p>
                      <span class="pull-right" style="font-size: 12px; color: green; font-style: italic;">' . $pemberitahuan->tanggal_pemberitahuan . '</span>
                    </a>
                  </li>';
    }
    $list_pemberitahuan 	.= '</ul></li>';
    $data['pemberitahuan']			= $list_pemberitahuan;
    $data['count_pemberitahuan']	= Pemberitahuan::where('status_pemberitahuan', '=', '0')
                      ->where('kode_cabang_tujuan', '=', Session::get('kode_cabang'))
                      ->count();
    return response()->json($data);
  }

  public function today_backoffice(){
    $awal 		= date('Y-m-d');
    $akhir 		= date('Y-m-d');
    $penjualan	= Penjualan::where(DB::raw('LEFT(tanggal_jual,10)'), '>=', $awal)
            ->where(DB::raw('LEFT(tanggal_jual,10)'), '<=', $akhir)
            ->get();
    $response 	= array(
      'penjualan'		=> $penjualan->sum('total_jual'),
      'pengunjung'	=> $penjualan->count(),
      'jual_tunai'	=> $penjualan->sum('total_jual') - $penjualan->sum('debit_nominal'),
      'jual_debit'	=> $penjualan->sum('debit_nominal')
    );
    return response()->json($response);
  }
}
