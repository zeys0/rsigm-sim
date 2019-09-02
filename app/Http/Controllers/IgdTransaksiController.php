<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use DB;
use App\Users;
use App\M_peg;
use App\Pasien;

class IgdTransaksiController extends Controller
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
        return view('igd.transaction_igd', $data);
    }

    public function dataDetailPasien(Request $request)
    {
        $dataDetailPasien     = Pasien::where('id', '=', $request->id)->first();
        return response()->json($dataDetailPasien);
    }

    public function dataPasienSelectOption(Request $request)
    {
        $dataPasienSelectOption      = Pasien::select('id', 'nama', 'alamat', 'tanggal_lahir', 'telp', 'nomor_rm')
            ->where('deleted_at', '=', null)
            ->where(DB::raw('UPPER(nama)'), 'like', '%' . strtoupper($request->q) . '%')
            ->offset(0)
            ->limit($request->page)
            ->get();

        $resultPasienSelectOption   = array(
            'total_count'             => 0,
            'incomplete_results'      => true,
            'items'                   => $dataPasienSelectOption
        );
        return response()->json($resultPasienSelectOption);
    }

    public function dataDokterSelectOption(Request $request)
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

    public function testOther()
    {
        return 'Test';
    }
}
