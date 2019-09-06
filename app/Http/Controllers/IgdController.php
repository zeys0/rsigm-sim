<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

use App\Pasien;
use App\LogIgd;
use App\MasterInstalasi;

use DB;
use Datatables;

class IgdController extends Controller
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

    public function formIgd(Request $request)
    {
        $data['instalasi']  = MasterInstalasi::get();
        $data['dataIgd']    = LogIgd::where('id', '=', $request->id)->first();
        if (!empty($request->id)) {

        }
        return view('igd.form_igd', $data);
    }

    public function dataIgd(Request $request)
    {
        $data   = LogIgd::with('pasien');

        return Datatables::of($data)
            ->addColumn(
                'action',
                function ($data) {
                    return  '<a id="btn-edit" class="btn m-btn m-btn--hover-brand m-btn--icon' .
                                'm-btn--icon-only m-btn--pill btn-sm" data-kode="' . $data->id . '">
                                <i class="fa fa-pencil-alt"></i>
                            </a>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function createIgd($pendaftaran_id, $igd_type, $user_id, $pasien_id, $keluhan)
    {
        DB::beginTransaction();
        try {
            $idIgd  = LogIgd::create(
                [
                    'log_pendaftaran_id'    =>  $pendaftaran_id,
                    'igd_type'              =>  $igd_type,
                    'datetime'              =>  date('Y-m-d H:i:s'),
                    'user_id'               =>  $user_id,
                    'pasien_id'             =>  $pasien_id,
                    'keluhan_utama'         =>  $keluhan
                ]
            )->id;

            DB::commit();
            // all good
            $response         = array(
                'status'          =>  true,
                'message'         =>  'Create data sukses.',
                'note'            =>  $idIgd
            );
        } catch (\Exception $e) {
            DB::rollback();
            // something went wrong
            $response   =   array(
                'status'    =>  false,
                'message'   =>  'Create data gagal.',
                'note'      =>  $e->getMessage()
            );
        }

        return $response;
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
