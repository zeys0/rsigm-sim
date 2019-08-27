<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use DB;
use App\Users;
use App\M_peg;
use App\Pasien;

class UgdTransaksiController extends Controller {

  public function __construct() 
  {
    $this->app    = array(
      'title'         =>  'RSIGM Sultan Agung',
      'description'   =>  'RSIGM Sultan Agung',
      'keywords'      =>  'RSIGM Sultan Agung',
      'author'        =>  'RSIGM Sultan Agung'
    );
  }
  
  public function index() {
    $data['app']    = $this->app;
    $data['peg']    = M_peg::get();
    return view('ugd.transaction_ugd');
  }

  public function data_pasien_select_option(Request $request)
  {
    $data_pasien_select_option      = Pasien::select('id', 'nm', 'almt', 'tgl_lhr', 'telp')
                                        ->where('del', '=', false)
                                        ->where(DB::raw('UPPER(nm)'), 'like', '%' . strtoupper($request->q) . '%')
                                        ->offset(0)
                                        ->limit($request->page)
                                        ->get();
    $result_pasien_select_option  = array(
      'total_count'                 => 0,
      'incomplete_results'          => true,
      'items'                       => $data_pasien_select_option
    );
    return response()->json($result_pasien_select_option);
  }

  public function data_detail_pasien(Request $request)
  {
    $data_detail_pasien             = Pasien::where('id', '=', $request->id)
                                        ->where('del', '=', false)
                                        ->first();
    return response()->json($data_detail_pasien);
  }

  public function data_dokter_select_option(Request $request)
  {
    $data_dokter_select_option      = M_peg::select('id', 'nm')
                                        ->where('del', '=', false)
                                        ->where(DB::raw('UPPER(nm)'), 'like', '%' . strtoupper($request->q) . '%')
                                        ->offset(0)
                                        ->limit($request->page)
                                        ->get();
    $result_dokter_select_option  = array(
      'total_count'                 => 0,
      'incomplete_results'          => true,
      'items'                       => $data_dokter_select_option
    );
    return response()->json($result_dokter_select_option);
  }
}
