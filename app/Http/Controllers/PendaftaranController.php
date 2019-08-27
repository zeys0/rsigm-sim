<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use DB;
use App\Users;
use App\M_peg;
use App\Pasien;
use Datatables;

class PendaftaranController extends Controller
{

  public function __construct() 
  {
    $this->app    = array(
      'title'         =>  'RSIGM Sultan Agung',
      'description'   =>  'RSIGM Sultan Agung',
      'keywords'      =>  'RSIGM Sultan Agung',
      'author'        =>  'RSIGM Sultan Agung'
    );
  }
  
  public function index()
  {
    $data['app']    = $this->app;
    // $data['peg']    = M_peg::get();
    return view('pasien.pendaftaran');
  }
  
  public function data_pendaftaran_pasien()
  {
    $data   = Pasien::where('del', '=', 'f');
    return Datatables::of($data)
      ->addColumn('action', function ($data) {
        // return '<div class="btn-group">
        //       <button id="btn-ubah" class="btn btn-xs btn-warning" 
        //         data-kode="'  .   $data->id     . '" 
        //         ><i class="icon-note"></i></button>
        //       <button id="btn-hapus" class="btn btn-xs btn-danger" 
        //         data-kode="'  .   $data->id   . '" 
        //         ><i class="icon-trash"></i></button>
        //     </div>';
        return  '<a class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm">
                  <i class="fa fa-pencil-alt"></i>
                </a>
                <a class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm">
                  <i class="fa fa-trash"></i>
                </a>';
      })
      ->addIndexColumn()
      ->make(true);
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
