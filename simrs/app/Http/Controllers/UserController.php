<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Datatables;
use DB;
use Mail;
use App\Users;
// use App\Cabang;
// use App\Jabatan;

class UserController extends Controller {

  public function __construct() {
    $this->app    = array(
      'title'         =>  'RSIGM Sultan Agung',
      'description'   =>  'RSIGM Sultan Agung',
      'keywords'      =>  'RSIGM Sultan Agung',
      'author'        =>  'RSIGM Sultan Agung'
    );
  }

  public function index() {
    $data['app']	= $this->app;
    $data['cabang']	= Cabang::where('status_cabang','=','0')
      ->where('kode_divisi', Session::get('kode_divisi'))
      ->orderBy('nama_cabang', 'ASC')
      ->get();
    $data['jabatan']= Jabatan::where('status_jabatan','=','0')
      ->where('kode_divisi', Session::get('kode_divisi'))
      ->orderBy('nama_jabatan', 'ASC')
      ->get();
    return view('master.data_karyawan', $data);
  }

  public function data(){
    $data 	= Karyawan::where('status_karyawan','=','0')
          ->whereHas('cabang', function ($query){
            $query->where('kode_divisi', '=', Session::get('kode_divisi'));
          })
          ->with('jabatan:kode_jabatan,nama_jabatan,jenis_jabatan')
          ->with('cabang:kode_cabang,nama_cabang');
    return Datatables::of($data)
      ->addColumn('action', function ($data) {
        return '<div class="btn-group">
              <button id="btn-ubah" class="btn btn-xs btn-warning" 
                data-kode="' 	. 	$data->kode_karyawan 		. '" 
                data-nama="' 	. 	$data->nama_karyawan 		. '"
                data-nik="' 	. 	$data->nik_karyawan 		. '" 
                data-alamat="' 	. 	$data->alamat_karyawan 		. '" 
                data-telepon="' . 	$data->telepon_karyawan 	. '" 
                data-email="' 	. 	$data->email_karyawan 		. '"
                data-cabang="' 	. 	$data->kode_cabang 			. '"
                data-jabatan="' . 	$data->kode_jabatan 		. '"
                ><i class="icon-note"></i></button>
              <button id="btn-hapus" class="btn btn-xs btn-danger" 
                data-kode="' 	. 	$data->kode_karyawan 		. '" 
                data-nama="' 	. 	$data->nama_karyawan 		. '"
                data-nik="' 	. 	$data->nik_karyawan 		. '" 
                data-alamat="' 	. 	$data->alamat_karyawan 		. '" 
                data-telepon="' . 	$data->telepon_karyawan 	. '" 
                data-email="' 	. 	$data->email_karyawan 		. '"
                data-cabang="' 	. 	$data->kode_cabang 			. '"
                data-jabatan="' . 	$data->kode_jabatan 		. '"
                ><i class="icon-trash"></i></button>
            </div>';
      })
      ->addIndexColumn()
      ->make(true);
  }

  public function tambah(Request $request){
    $this->validate($request,[
      'nama'		=> 	'required',
      'alamat'	=> 	'required',
      'telepon'	=> 	'required',
      'email'		=> 	'required',
      'jabatan'	=> 	'required',
      'cabang'	=> 	'required'
    ]);

    $check 	= Karyawan::where('status_karyawan',	'<>', 	'1')
            ->where(function ($query) use ($request) {
              $query->where('email_karyawan', '=', 	$request->email)
                ->orWhere('nik_karyawan', 	'=', 	$request->nik);
            })
            ->get();
    if (count($check)==0){
      $q=DB::table('tabel_karyawan')->select(DB::raw('MAX(kode_karyawan) as id_max'));
      if($q->count()>0) {
        foreach($q->get() as $k) {
          $kode_baru 	= str_pad((((int)$k->id_max)+1), 8, "0", STR_PAD_LEFT);
        }
      } else {
        $kode_baru 		= "00000001";
      }
      $pass_baru 			= Hash::make('123456');
      Karyawan::create([
        'kode_karyawan'		=> 	$kode_baru,
        'kode_cabang'		=> 	$request->cabang,
        'kode_jabatan'		=> 	$request->jabatan,
        'kode_divisi'		=> 	Session::get('kode_divisi'),
        'nama_karyawan'		=> 	$request->nama,
        'nik_karyawan'		=> 	$kode_baru,
        'alamat_karyawan'	=> 	$request->alamat,
        'telepon_karyawan'	=> 	$request->telepon,
        'email_karyawan'	=> 	$request->email,
        'pass_karyawan'		=> 	$pass_baru,
        'status_karyawan'	=> 	'0'
      ]);
      $response 	= array(
        'status'	=> 	TRUE,
        'message'	=>	'Simpan data sukses.'
      );
    } else {
      $response 	= array(
        'status'	=> 	FALSE,
        'message'	=>	'Email atau NIK sudah terdaftar.'
      );
    }
    return response()->json($response);
  }

  public function ubah( Request $request ){
    $this->validate($request,[
      'kode'		=> 	'required',
      'nama'		=> 	'required',
      'alamat'	=> 	'required',
      'telepon'	=> 	'required',
      'email'		=> 	'required',
      'jabatan'	=> 	'required',
      'cabang'	=> 	'required'
    ]);

    $check 	= Karyawan::where('status_karyawan',	'<>', 	'1')
            ->where('kode_karyawan', 		'<>', 	$request->kode)
            ->where(function ($query) use ($request) {
              $query->where('email_karyawan', '=', 	$request->email)
                ->orWhere('nik_karyawan', 	'=', 	$request->nik);
            })
            ->get();
    if (count($check)==0){
      $data = [
        'kode_cabang'		=> 	$request->cabang,
        'kode_jabatan'		=> 	$request->jabatan,
        'nama_karyawan'		=> 	$request->nama,
        'alamat_karyawan'	=> 	$request->alamat,
        'telepon_karyawan'	=> 	$request->telepon,
        'email_karyawan'	=> 	$request->email,
      ];
      $update = Karyawan::where('kode_karyawan', $request->kode)->update($data);
      $response 	= array(
        'status'	=> 	TRUE,
        'message'	=>	'Ubah Data Sukses.'
      );
    } else {
      $response 	= array(
        'status'	=> 	FALSE,
        'message'	=>	'Email atau NIK sudah terdaftar.'
      );
    }
    return response()->json($response);
  }

  public function hapus( Request $request ){
    $data = [
      'status_karyawan'=> 	'1'
    ];
    $update = Karyawan::where('kode_karyawan', $request->kode)->update($data);
    $response 	= array(
      'status'	=> 	TRUE,
      'message'	=>	'Hapus Data Sukses.'
    );
    return response()->json($response);
  }
  
  public function login(Request $request) {
    $username       = $request->username;
    $password       = $request->password;
    $time_check     = time()-1200;
    $data           = Users::where('username', '=', $username)->first();
    if (count($data) == 0) {
      Session::flash('message', 'Username not found.'); 
      $data['app']  = $this->app;
      return view('login_page', $data);
      // return redirect('/');
    } else {
        if (Hash::check($password, $data->password)) {
          Session::put('user_id',         $data->id         );
          Session::put('user_full_name',  $data->full_name  );
          Session::put('user_email',      $data->email      );
          Session::flash('message',       'Login success.'  );
          return redirect('/');
        } else { 
          Session::flash('message', 'Passwords not match.'); 
          $data['app']  =   $this->app;
          return view('login_page', $data);
        }
    }
  }

  public function logout() {
    Session::flush();
    return redirect('/');
  }

  public function edit_pass(Request $request) {
    $this->validate($request,[
      'pass1'		=> 	'required',
      'pass2'		=> 	'required',
      'pass3'		=> 	'required'
    ]);

      if ($request->pass2==$request->pass3){
        $check 		= Karyawan::where('kode_karyawan', '=', Session::get('kode_karyawan'))
                ->where('status_karyawan', '=', '0')
                ->first();
        if (Hash::check($request->pass1, $check->pass_karyawan)) {
          Karyawan::where('kode_karyawan', '=', Session::get('kode_karyawan'))
            ->where('status_karyawan', '=', '0')
            ->update([
              'pass_karyawan' => Hash::make($request->pass2)
            ]);
          $response = array(
            'status'	=> TRUE,
            'message'	=> 'Ganti Password sukses.'
          );
        } else {
          $response = array(
            'status'	=> FALSE,
            'message'	=> 'Password lama tidak sesuai.'
          );
        }	
      } else {
        $response = array(
          'status'	=> FALSE,
          'message'	=> 'Re-type Password tidak sesuai.'
        );
      }
    return response()->json($response);
  }

  public function send_mail_lupa_pass(Request $request) {
    // $kode_karyawan 	= 	$request->email;
    // $data 			= 	Karyawan::where('email_karyawan', '=', $kode_karyawan)
    // 						->where('status_karyawan', '=', '0')
    // 						->get();
    $data 			= 	Karyawan::first();
    return view('lupa_pass_email', $data);
    // try {
    // 	Mail::send(
    // 		'lupa_pass_email', ['data' => $data], 
    // 		function ($message) use ($request, $data) {
    // 		$message->subject('Lupa Password');
    // 		$message->from('biru.testemail@gmail.com', 'MyToko');
    // 		$message->to('m.choeroni1988@gmail.com');
    // 	});
    // 	// Mail::send('view name', ['data'=>$data], function($message)
  //  //                  {
  //  //                      $message->to('test@gmail.com', 'Email Message')->subject('Enquiry From Page!');
  //  //                  });
    // 	$response 	= array(
    // 		'status'	=> 1,
    // 		'message'	=> 'Kirim email sukses.'
    // 	);
    // 	return response()->json($response);
    // } catch (Exception $e){
    // 	$response 	= array(
    // 		'status'	=> 0,
    // 		'message'	=> 'Kirim email gagal.'
    // 	);
    // 	return response()->json($response);
    // }
  }
}
