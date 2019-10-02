<?php

namespace App\Http\Controllers;

use App\Services\IgdService;
use App\Services\PendaftaranService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Responses\SelectOptionResponse;

use DB;
use App\Pasien;
use App\LogPendaftaran;
use App\MasterInstalasi;
use App\MasterUnit;
use App\RiwayatPasien;
use Datatables;
use Validator;
use Carbon\Carbon;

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
        $data['app']        = $this->app;
        return view('pasien.pendaftaran', $data);
    }

    public function formPendaftaran(Request $request)
    {
        $data['instalasi']  = MasterInstalasi::get();
        $data['unit']       = MasterUnit::get();
        return view('pasien.form_pendaftaran', $data);
    }

    public function showFormDetailPasien(Request $request)
    {
        $data['instalasi']  = MasterInstalasi::get();
        $data['unit']       = MasterUnit::get();
        $data['pasien']     = Pasien::where('id', '=', $request->id)->first();
        return view('pasien.form_pasien_detail', $data);
    }

    public function dataPendaftaranPasien(Request $request)
    {
        $data   = LogPendaftaran::with('pasien')
            ->with('master_instalasi');

        return Datatables::of($data)
            ->addColumn(
                'action',
                function ($data) {
                    return  '<a href="' . url('pendaftaran/pendaftaranDetailPasien?id=') . $data->id  . '" class="btn btn-xs btn-round btn-success">
                            <i class="la flaticon-search-2"></i>
                        </a>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function createPendaftaranPasien(Request $request, IgdService $igdService)
    {
        if (empty($request->pasien_id)) {
            // return 'Pasien Baru';
            // Pasien belum terdaftar, create pasien baru
            $validator = Validator::make(
                request()->all(),
                [
                    'nama'              =>  'required',
                    'alamat'            =>  'required',
                    'agama'             =>  'required',
                    'golongan_darah'    =>  'required',
                    'tanggal_lahir'     =>  'required',
                    'kelamin'           =>  'required',
                    'status_pernikahan' =>  'required'
                ]
            );

            if ($validator->fails()) {
                redirect()
                    ->back()
                    ->withErrors($validator->errors());
                $response   =   array(
                    'status'    =>  false,
                    'message'   =>  'Data tidak lengkap.',
                    'note'      =>  $validator->errors()
                );
            } else {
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

                if ($statusIdCard<=3) {
                    $checkPasienAvailable   =   Pasien::where(
                        function ($query) use ($request) {
                            if (!empty($request->ktp)) {
                                $query->orWhere('ktp', '=', $request->ktp);
                            }
                            if (!empty($request->sim)) {
                                $query->orWhere('sim', '=', $request->sim);
                            }
                            if (!empty($request->passport)) {
                                $query->orWhere('passport', '=', $request->passport);
                            }
                        }
                    )
                    ->where('deleted_at', '=', null)
                    ->get();

                    if (count($checkPasienAvailable)==0 ) {
                        DB::beginTransaction();
                        try {
                            // 1. Create Data Pasien (pasien).
                            // 2. Create Data Pendaftaran (log_pendaftaran).
                            // 3. Create Data Riwayat Pasien (riwayat_pasien).
                            // 4. Create Data open Poli/IGD (sesuai refrensi instalasi masing-masing).
                            $newNomorRm       = $this->createNewNomorRm();
                            $idPasienCreated  = Pasien::create(
                                [
                                    'nama'              =>  $request->nama,
                                    'nomor_rm'          =>  $newNomorRm,
                                    'alamat'            =>  $request->alamat,
                                    'agama'             =>  $request->agama,
                                    'golongan_darah'    =>  $request->golongan_darah,
                                    'tanggal_lahir'     =>  date('Y-m-d', strtotime($request->tanggal_lahir)),
                                    'kelamin'           =>  $request->kelamin,
                                    'status_pernikahan' =>  $request->status_pernikahan,
                                    'pekerjaan'         =>  $request->pekerjaan,
                                    'telp'              =>  $request->telp,
                                    'ktp'               =>  ((!empty($request->ktp)) ? $request->ktp : ''),
                                    'sim'               =>  ((!empty($request->sim)) ? $request->sim : ''),
                                    'passport'          =>  ((!empty($request->passport)) ? $request->passport : ''),
                                    'alergi'            =>  $request->alergi
                                ]
                            )->id;

                            $newNomorPendaftaran    = $this->createNewNomorPendaftaran();
                            $idPendaftaranCreated   = LogPendaftaran::create(
                                [
                                    'nomor_pendaftaran'     => $newNomorPendaftaran,
                                    'pasien_id'             => $idPasienCreated,
                                    'nomor_rm'              => '',
                                    'datetime'              => date('Y-m-d H:i:s'),
                                    'user_id'               => Session::get('user_id'),
                                    'instalasi_id'          => $request->instalasi_id
                                ]
                            )->id;

                            app('App\Http\Controllers\RiwayatPasienController')->createRiwayatPasien($idPendaftaranCreated, $idPasienCreated, '', 'Pendaftaran', 'log_pendaftaran', $idPendaftaranCreated, '');

                            switch ($request->instalasi_id) {
                            case PendaftaranService::INSTALASI_IGD:
                                $igd    = $igdService->createLogIgd($idPendaftaranCreated, $request->igd_type, Session::get('user_id'), $idPasienCreated, $request->keluhan);
                                if ($igd['status']==true) {
                                    app('App\Http\Controllers\RiwayatPasienController')->createRiwayatPasien($idPendaftaranCreated, $idPasienCreated, '', 'IGD', 'log_igd', $igd['id'], '');
                                }
                                if ($request->oral_screening=='on') {
                                    $oralScreening    = app('App\Http\Controllers\OralScreeningController')->createOralScreening($idPendaftaranCreated, Session::get('user_id'), $idPasienCreated);
                                    if ($oralScreening['status']==true) {
                                        app('App\Http\Controllers\RiwayatPasienController')->createRiwayatPasien($idPendaftaranCreated, $idPasienCreated, '', 'Oral Screening', 'log_oralscreening', $oralScreening['id'], '');
                                    }
                                }
                                break;
                            case PendaftaranService::INSTALASI_RAWAT_INAP:

                                break;
                            case PendaftaranService::INSTALASI_RAWAT_JALAN:

                                break;
                            default:

                            }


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
            }
        } else {
            // return 'Pasien Lama';
            $newNomorPendaftaran    = $this->createNewNomorPendaftaran();
            $idPendaftaranCreated   = LogPendaftaran::create(
                [
                    'nomor_pendaftaran'     => $newNomorPendaftaran,
                    'pasien_id'             => $request->pasien_id,
                    'nomor_rm'              => '',
                    'datetime'              => date('Y-m-d H:i:s'),
                    'user_id'               => Session::get('user_id'),
                    'instalasi_id'          => $request->instalasi_id
                ]
            )->id;

            //Create Riwayat Pendaftaran
            app('App\Http\Controllers\RiwayatPasienController')->createRiwayatPasien($idPendaftaranCreated, $request->pasien_id, '', 'Pendaftaran', 'log_pendaftaran', $idPendaftaranCreated, '');

            switch ($request->instalasi_id) {
                case "1":
                    // IGD
                    $igd    = $igdService->createLogIgd($idPendaftaranCreated, $request->igd_type, Session::get('user_id'), $request->pasien_id, $request->keluhan);
                    if ($igd['status']==true) {
                        app('App\Http\Controllers\RiwayatPasienController')->createRiwayatPasien($idPendaftaranCreated, $request->pasien_id, '', 'IGD', 'log_igd', $igd['id'], '');
                    }
                    if ($request->oral_screening=='on') {
                        $oralScreening    = app('App\Http\Controllers\OralScreeningController')->createOralScreening($idPendaftaranCreated, Session::get('user_id'), $request->pasien_id);
                        if ($oralScreening['status']==true) {
                            app('App\Http\Controllers\RiwayatPasienController')->createRiwayatPasien($idPendaftaranCreated, $request->pasien_id, '', 'Oral Screening', 'log_oralscreening', $oralScreening['id'], '');
                        }
                    }
                    break;
                case "2":
                    // Rawat Inap
                    $riwayatId  = app('App\Http\Controllers\RiwayatPasienController')->createRiwayatPasien($request->pasien_id, '', 'IGD', 'Log_igd', $idPendaftaranCreated, '');
                    $igdId      = app('App\Http\Controllers\IgdController')->createIgd($idPendaftaranCreated, $request->igd_type, Session::get('user_id'), $request->pasien_id, $request->keluhan);
                    // echo "Your favorite color is blue!";
                    break;
                case "3":
                    // Rawat Jalan
                    // echo "Your favorite color is green!";
                    break;
                default:
                    // echo "Your favorite color is neither red, blue, nor green!";
            }

            $response         = array(
                'status'          =>  true,
                'message'         =>  'Simpan data sukses.',
                'note'            =>  $idPendaftaranCreated
            );
        }

        return response()->json($response);
    }

    public function validasiKtp(Request $request)
    {
        $checkValidasiKtp   = Pasien::where('ktp', '=', $request->id)
        ->first();

        if ($checkValidasiKtp) {
            $response   = array(
                'status'  => false,
                'message' => 'KTP : ' . $request->id . ' sudah tersedia.',
                'note'    => '<i class="icon-close" style="color: #f4516c;"></i>'
            );
        } else {
            $response   = array(
                'status'  => true,
                'message' => 'KTP belum tersedia.',
                'note'    => '<i class="icon-check" style="color: #299781;"></i>'
            );
        }
        return response()->json($response);
    }

    public function validasiSim(Request $request)
    {
        $checkValidasiSim   = Pasien::where('sim', '=', $request->id)
        ->first();

        if ($checkValidasiSim) {
            $response   = array(
                'status'  => false,
                'message' => 'SIM : ' . $request->id . ' sudah tersedia.',
                'note'    => '<i class="icon-close" style="color: #f4516c;"></i>'
            );
        } else {
            $response   = array(
                'status'  => true,
                'message' => 'SIM belum tersedia.',
                'note'    => '<i class="icon-check" style="color: #299781;"></i>'
            );
        }
        return response()->json($response);
    }

    public function validasiPassport(Request $request)
    {
        $checkValidasiPassport   = Pasien::where('passport', '=', $request->id)
        ->first();

        if ($checkValidasiPassport) {
            $response   = array(
                'status'  => false,
                'message' => 'Passport : ' . $request->id . ' sudah tersedia.',
                'note'    => '<i class="icon-close" style="color: #f4516c;"></i>'
            );
        } else {
            $response   = array(
                'status'  => true,
                'message' => 'Passport belum tersedia.',
                'note'    => '<i class="icon-check" style="color: #299781;"></i>'
            );
        }
        return response()->json($response);
    }

    public function dataPasienSelectOption(Request $request)
    {
        $dataPasienSelectOption      =  Pasien::select('id', 'nm', 'almt', 'tgl_lhr', 'telp')
            ->where('del', '=', false)
            ->where(DB::raw('UPPER(nm)'), 'like', '%' . strtoupper($request->q) . '%')
            ->offset(0)
            ->limit($request->page)
            ->get();
        return new SelectOptionResponse($dataPasienSelectOption);
    }

    public function dataDetailPasien(Request $request)
    {
        $data_detail_pasien             = Pasien::where('id', '=', $request->id)
                                            ->where('del', '=', false)
                                            ->first();
        return response()->json($data_detail_pasien);
    }

    public function dataDokterSelectOption(Request $request)
    {
        $dataDokterSelectOption      = M_peg::select('id', 'nm')
            ->where('del', '=', false)
            ->where(DB::raw('UPPER(nm)'), 'like', '%' . strtoupper($request->q) . '%')
            ->offset(0)
            ->limit($request->page)
            ->get();
        return new SelectOptionResponse($dataDokterSelectOption);
    }

    public function createNewNomorRm()
    {
        $defaultFormat    = date('Y-m-');
        $getLastNomorRm   = DB::table('pasien')->select(DB::raw('IFNULL(MAX(nomor_rm),0) as id_max'))
            ->where('nomor_rm', 'like', '%' . $defaultFormat . '%')
            ->first();
        $resultNewNomorRm = $defaultFormat . str_pad(((int)(substr($getLastNomorRm->id_max, -5))+1), 5, "0", STR_PAD_LEFT);
        return $resultNewNomorRm;
    }

    public function createNewNomorPendaftaran()
    {
        $defaultFormat    = date('Ymd-');
        $getLastNomorPendaftaran   = DB::table('log_pendaftaran')->select(DB::raw('IFNULL(MAX(nomor_pendaftaran),0) as id_max'))
            ->where('nomor_pendaftaran', 'like', '%' . $defaultFormat . '%')
            ->first();
        $resultNewNomorPendaftaran = $defaultFormat . str_pad(((int) (substr($getLastNomorPendaftaran->id_max, -4)) + 1), 4, "0", STR_PAD_LEFT);
        return $resultNewNomorPendaftaran;
    }

    public function getRiwayatPasienOralScreening(Request $request)
    {
        $getRiwayatPasienOralScreening   = RiwayatPasien::where('pasien_id', '=', $request->id)
            ->where('log_type', '=', 'Oral Screening')
            ->orderBy('datetime', 'desc')
            ->first();

        if ($getRiwayatPasienOralScreening) {
            $dateStart  = Carbon::parse(date('Y-m-d H:i:s', strtotime($getRiwayatPasienOralScreening->datetime)));
            $dateNow    = Carbon::now();

            $diff = $dateStart->diffInMonths($dateNow);
            if ($diff<=3) {
                $response   = array(
                    'status'  => true,
                    'message' => 'Data ditemukan.',
                    'data'    => $getRiwayatPasienOralScreening,
                    'selisih' => $diff
                );
            } else {
                $response   = array(
                    'status'  => false,
                    'message' => 'Data ditemukan.',
                    'data'    => $getRiwayatPasienOralScreening,
                    'selisih' => $diff
                );
            }
        } else {
            $response   = array(
                'status'  => false,
                'message' => 'Data tidak ditemukan.',
                'data'    => $getRiwayatPasienOralScreening
            );
        }
        return response()->json($response);
    }

    Public function detailKunjunganPasien(Request $request)
    {
        $data['dataPendaftaran']    = LogPendaftaran::where('id', '=', $request->id)->first();
        $form                       = array();
        foreach ($data['dataPendaftaran']->riwayat_pasien as $dataForm) {
            $form[]     = array(
                'nama_transaksi'    => $dataForm->log_type,
                'data'              => DB::table($dataForm->log_table)
                    ->where('id', '=', $dataForm->log_id)
                    ->first()
            );
        }
        $data['form']               = $form;
        return view('pasien.form_kunjungan_pasien', $data);
    }
}
