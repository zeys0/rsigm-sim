<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use Datatables;
use DB;
use View;
use Auth;
use Carbon\Carbon;
use Spipu\Html2Pdf\Html2Pdf;

use App\MasterUnit;
use App\Pasien;
use App\PasienTemp;
use App\PasienPendidikan;
use App\PasienPekerjaan;

class PendaftaranTmpController extends Controller
{

    public function index(Request $request)
    {
        $data['app']            = $this->app;
        $data['unit']           = MasterUnit::where('deleted_at', '=', null)
            ->whereNotIn('unit', ['Farmasi', 'Billing', 'Lab Dental', 'Lab Klinik', 'Oral Screening'])
            ->orderBy('unit', 'ASC')->get();
        $data['pendidikanList'] = PasienPendidikan::get();
        $data['pekerjaanList']  = PasienPekerjaan::get();
        return view('pages.pendaftaran.pendaftaran_online', $data);
    }

    public function create(Request $request) 
    {
        if (!empty($request->pasien_id)) {

        } else {
            $PasienTemp  = PasienTemp::create(
                [
                    'nama'              => $request->nama,
                    'alamat'            => $request->alamat,
                    'agama'             => $request->agama,
                    'golongan_darah'    => $request->golongan_darah,
                    'tanggal_lahir'     => date('Y-m-d', strtotime($request->tanggal_lahir)),
                    'kelamin'           => $request->kelamin,
                    'status_pernikahan' => $request->status_pernikahan,
                    'pekerjaan'         => $request->pekerjaan,
                    'telp'              => $request->telp,
                    'ktp'               => ((!empty($request->ktp)) ? $request->ktp : ''),
                    'sim'               => ((!empty($request->sim)) ? $request->sim : ''),
                    'passport'          => ((!empty($request->passport)) ? $request->passport : ''),
                    'alergi'            => $request->alergi,
                    'kelurahan_id'      => $request->kelurahan_id,
                    'pekerjaan_id'      => $request->pekerjaan_id,
                    'pendidikan_id'     => $request->pendidikan_id
                ]
            );
        }
    }

    public function dataDetailPasienByNikSimPassport(Request $request)
    {
        $data_detail_pasien = Pasien::where('deleted_at', '=', null)
            ->where( 
                function ($query) use ($request) {
                    $query->where('ktp', '=', $request->id);
                    $query->orWhere('sim', '=', $request->id);
                    $query->orWhere('passport', '=', $request->id);
                }
            )
            ->with('logPendaftaranToday')
            ->first();
        
        if (!empty($data_detail_pasien)) {
            $response   = array(
                'status'    => true,
                'message'   => 'Data ditemukan.',
                'data'      => $data_detail_pasien
            );
        } else {
            $data_detail_pasien_temp = Pasien::where('deleted_at', '=', null)
                ->where( 
                    function ($query) use ($request) {
                        $query->where('ktp', '=', $request->id);
                        $query->orWhere('sim', '=', $request->id);
                        $query->orWhere('passport', '=', $request->id);
                    }
                )
                ->with('logPendaftaranToday')
                ->first();
            if (!empty($data_detail_pasien_temp)) {
                $response   = array(
                    'status'    => true,
                    'message'   => 'Data ditemukan.',
                    'data'      => $data_detail_pasien_temp
                );
            } else {
                $response   = array(
                    'status'    => false,
                    'message'   => 'Data tidak ditemukan.',
                    'data'      => ''
                );
            }
        }
        return response()->json($response);
    }
}
