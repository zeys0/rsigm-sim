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
        return view('pasien.pendaftaran');
    }
  
    public function dataPendaftaranPasien() 
    {
        $data   = Pasien::with('logPendaftaran')
                      ->where('deleted_at', '=', null);
        return Datatables::of($data)
            ->addColumn('action', function ($data) { 
                return  '<a class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm" data-kode="' . $data->id . '">
                            <i class="fa fa-pencil-alt"></i>
                          </a>
                          <a class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm" data-kode="' . $data->id . '">
                            <i class="fa fa-trash"></i>
                          </a>';
            })
            ->addIndexColumn()
            ->make(true);
    }

    public function createPendaftaranPasien(Request $request) 
    {
        $this->validate($request, [
            'nama'              =>  'required',
            'alamat'            =>  'required',
            'agama'             =>  'required',
            'golongan_darah'    =>  'required',
            'tanggal_lahir'     =>  'required',
            'kelamin'           =>  'required',
            'status_pernikahan' =>  'required',
            'telp'              =>  'required'
        ]);

        $statusIdCard   = 0;
        // Jika value=3 maka pasien tidak memiliki idCard
        if (!empty($request->ktp)) {
            $statusIdCard++;
        };

        if (!empty($request->sim)) {
            $statusIdCard++;
        };

        if (!empty($request->passport)) {
            $statusIdCard++;
        };

        if ($statusIdCard<3) {
            $checkPasienAvailable   = Pasien::where(function($query) use ($request) {
                                          if (!empty($request->ktp)) {
                                              $query->orWhere('ktp', '=', $request->ktp);
                                          }
                                          if (!empty($request->sim)) {
                                              $query->orWhere('sim', '=', $request->sim);
                                          }
                                          if (!empty($request->passport)) {
                                            $query->orWhere('passport', '=', $request->passport);
                                          }
                                      })
                                      ->where('deleted_at', 'is not', null)
                                      ->get();
            if (count($checkPasienAvailable)==0){
                DB::beginTransaction();
                try {
                    $newNomorRm   = $this->createNewNomorRm();
                    $kode_baru    = DB::table('tabel_jual')->select(DB::raw('IFNULL(MAX(kode_jual),0) as id_max'))
                        ->where('kode_jual', 'like', '%' . $awalan . '%')
                        ->get();
                    $kode_trans   = $awalan . str_pad(((int)(substr($kode_baru[0]->id_max,-5))+1), 5, "0", STR_PAD_LEFT);
                    $idPasienCreated  = Pasien::create([
                                            'nama'              =>  $request->nama,
                                            'nomor_rm'          =>  $newNomorRm,
                                            'alamat'            =>  $request->alamat,
                                            'agama'             =>  $request->agama,
                                            'golongan_darah'    =>  $request->golongan_darah,
                                            'tanggal_lahir'     =>  date('Y-m-d', strtotime($request->tanggal_lahir)),
                                            'kelamin'           =>  $request->kelamin,
                                            'status_pernikahan' =>  $request->status_pernikahan,
                                            'telp'              =>  $request->telp,
                                            'ktp'               =>  ((!empty($request->ktp)) ? $request->ktp : ''),
                                            'sim'               =>  ((!empty($request->ktp)) ? $request->ktp : ''),
                                            'passport'          =>  ((!empty($request->ktp)) ? $request->ktp : ''),
                                            'alergi'            =>  $request->alergi
                                        ]);
                    DB::commit();
                    // all good
                    $response         = array(
                      'status'          =>  true,
                      'message'         =>  'Simpan data sukses.',
                      'note'            =>  $idPasienCreated
                    );
                } catch (\Exception $e) {
                    DB::rollback();
                    // something went wrong
                    $response   =   array(
                        'status'    =>  false,
                        'message'   =>  'Simpan data gagal.',
                        'note'      =>  $e->getMessage()
                    );
                }
            } else {
                $response = array(
                    'status'  =>  false,
                    'message' =>  'Data sudah tersedia.',
                    'note'    =>  ''
                );
            }
        } else {
            $response = array(
                'status'  =>  false,
                'message' =>  'Setidaknya harus memiliki satu Tanda Pengenal (KTP/SIM/Passport).',
                'note'    =>  ''
            );
        }

        return response()->json($response);
    }

    public function dataPasienSelectOption(Request $request)
    {
        $dataPasienSelectOption      = Pasien::select('id', 'nm', 'almt', 'tgl_lhr', 'telp')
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

    public function createNewNomorRm() 
    {
        $defaultFormat    = date('Y-m-');          
        $getLastNomorRm   = DB::table('pasien')->select(DB::raw('IFNULL(MAX(nomor_rm),0) as id_max'))
                            ->where('kode_jual', 'like', '%' . $defaultFormat . '%')
                            ->first();
        $resultNewNomorRm = $awalan . str_pad(((int)(substr($getLastNomorRm->id_max,-5))+1), 5, "0", STR_PAD_LEFT);
        return $resultNewNomorRm;
    }
}
