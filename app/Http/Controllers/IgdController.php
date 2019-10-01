<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Responses\SelectOptionResponse;

use App\Http\Responses\IgdFormResponse;
use App\Services\IgdService;
use App\Pasien;
use App\LogIgd;
use App\Karyawan;

use DB;

class IgdController extends Controller
{
    private $igdService;

    public function __construct(IgdService $igdService)
    {
        $this->app    = array(
            'title'         =>  'RSIGM Sultan Agung',
            'description'   =>  'RSIGM Sultan Agung',
            'keywords'      =>  'RSIGM Sultan Agung',
            'author'        =>  'RSIGM Sultan Agung'
        );
        $this->igdService = $igdService;
    }

    public function index()
    {
        $data['app']    = $this->app;
        return view('pages.igd.transaction_igd', $data);
    }

    public function formIgd(Request $request)
    {
        $igd = LogIgd::where('id', '=', $request->id)->first();
        return new IgdFormResponse($igd);
    }

    public function getLogIgd(Request $request)
    {
        $logIgdList = $this->igdService->getLogIgdInRange($request->tanggal_awal, $request->tanggal_akhir);
        return $this->igdService->datatableLogIgd($logIgdList);
    }

    public function createLogIgd($pendaftaran_id, $igd_type, $user_id, $pasien_id, $keluhan)
    {
        $response = $this->igdService->createLogIgd($pendaftaran_id, $igd_type, $user_id, $pasien_id, $keluhan);
        return redirect('igd')->with('info', $response);
    }

    public function updateLogIgd(Request $request)
    {
        $response = $this->igdService->updateLogIgd($request);
        return redirect('igd')->with('info', $response);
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
        return new SelectOptionResponse($dataPasienSelectOption);
    }

    public function dataDokterSelectOption(Request $request)
    {
        $dataDokterSelectOption      = Karyawan::select('id', 'nomor_induk', 'tipe', 'nama')
            ->where('tipe', '=', 'Dokter')
            ->where(DB::raw('UPPER(nama)'), 'like', '%' . strtoupper($request->q) . '%')
            ->offset(0)
            ->limit($request->page)
            ->get();
        return new SelectOptionResponse($dataDokterSelectOption);
    }
}
