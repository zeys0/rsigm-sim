<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\PendaftaranRequest;
use App\Services\PendaftaranService;
use App\Services\IgdService;
use App\Http\Responses\SelectOptionResponse;
use App\Http\Responses\IgdFormResponse;
use App\Repositories\LogIgdRepository;

use App\Pasien;
use App\LogPendaftaran;
use App\LogOralScreening;
use App\MasterInstalasi;
use App\MasterUnit;
use App\RiwayatPasien;
use App\Karyawan;

use Carbon\Carbon;
use Datatables;
use View;
use DB;

class PendaftaranController extends Controller
{
    protected $igdService;

    public function __construct(IgdService $igdService)
    {
        parent::__construct();
        $this->igdService = $igdService;
    }

    public function index()
    {
        $data['app'] = $this->app;

        return view('pages.pasien.pendaftaran', $data);
    }

    public function formPendaftaran(Request $request)
    {
        $data['instalasi'] = MasterInstalasi::get();
        $data['unit'] = MasterUnit::get();

        return view('pages.pasien.form_pendaftaran', $data);
    }

    public function showFormDetailPasien(Request $request)
    {
        $data['instalasi'] = MasterInstalasi::get();
        $data['unit'] = MasterUnit::get();
        $data['pasien'] = Pasien::where('id', '=', $request->id)->first();

        return view('pages.pasien.form_pasien_detail', $data);
    }

    public function dataPendaftaranPasien(Request $request)
    {
        $data = LogPendaftaran::with('pasien')->with('master_instalasi');

        return Datatables::of($data)
            ->addColumn(
                'action',
                function ($data) {
                    return  '<a href="'.url('pendaftaran/pendaftaranDetailPasien?id=').$data->id.'" class="btn btn-xs btn-round btn-success">
                            <i class="la flaticon-search-2"></i>
                        </a>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function createPendaftaranPasien(PendaftaranRequest $request, PendaftaranService $pendaftaranService)
    {
        try {
            $pendaftaranService->validateNewPasien($request);
            $pendaftaranService->createPendaftaran($request);
            $response = array(
                'status' => true,
                'message' => 'Simpan data sukses.',
            );
        } catch (\Exception $exception) {
            $response = array(
                'status' => false,
                'message' => 'Simpan data gagal.',
                'note' => $exception->getMessage(),
            );
        }

        return response()->json($response);
    }

    public function validasiKtp(Request $request)
    {
        $checkValidasiKtp = Pasien::where('ktp', '=', $request->id)->first();

        if ($checkValidasiKtp) {
            $response = array(
                'status' => false,
                'message' => 'KTP : '.$request->id.' sudah tersedia.',
                'note' => '<i class="icon-close" style="color: #f4516c;"></i>',
            );
        } else {
            $response = array(
                'status' => true,
                'message' => 'KTP belum tersedia.',
                'note' => '<i class="icon-check" style="color: #299781;"></i>',
            );
        }

        return response()->json($response);
    }

    public function validasiSim(Request $request)
    {
        $checkValidasiSim = Pasien::where('sim', '=', $request->id)->first();

        if ($checkValidasiSim) {
            $response = array(
                'status' => false,
                'message' => 'SIM : '.$request->id.' sudah tersedia.',
                'note' => '<i class="icon-close" style="color: #f4516c;"></i>',
            );
        } else {
            $response = array(
                'status' => true,
                'message' => 'SIM belum tersedia.',
                'note' => '<i class="icon-check" style="color: #299781;"></i>',
            );
        }

        return response()->json($response);
    }

    public function validasiPassport(Request $request)
    {
        $checkValidasiPassport = Pasien::where('passport', '=', $request->id)->first();

        if ($checkValidasiPassport) {
            $response = array(
                'status' => false,
                'message' => 'Passport : '.$request->id.' sudah tersedia.',
                'note' => '<i class="icon-close" style="color: #f4516c;"></i>',
            );
        } else {
            $response = array(
                'status' => true,
                'message' => 'Passport belum tersedia.',
                'note' => '<i class="icon-check" style="color: #299781;"></i>',
            );
        }

        return response()->json($response);
    }

    public function dataPasienSelectOption(Request $request)
    {
        $dataPasienSelectOption = Pasien::select('id', 'nm', 'almt', 'tgl_lhr', 'telp')
            ->where('del', '=', false)
            ->where(DB::raw('UPPER(nm)'), 'like', '%'.strtoupper($request->q).'%')
            ->offset(0)
            ->limit($request->page)
            ->get();

        return new SelectOptionResponse($dataPasienSelectOption);
    }

    public function dataDetailPasien(Request $request)
    {
        $data_detail_pasien = Pasien::where('id', '=', $request->id)
                                            ->where('del', '=', false)
                                            ->first();

        return response()->json($data_detail_pasien);
    }

    public function dataDokterSelectOption(Request $request)
    {
        $dataDokterSelectOption = M_peg::select('id', 'nm')
            ->where('del', '=', false)
            ->where(DB::raw('UPPER(nm)'), 'like', '%'.strtoupper($request->q).'%')
            ->offset(0)
            ->limit($request->page)
            ->get();

        return new SelectOptionResponse($dataDokterSelectOption);
    }

    public function getRiwayatPasienOralScreening(Request $request)
    {
        $getRiwayatPasienOralScreening = RiwayatPasien::where('pasien_id', '=', $request->id)
            ->where('log_type', '=', 'Oral Screening')
            ->orderBy('datetime', 'desc')
            ->first();

        if ($getRiwayatPasienOralScreening) {
            $dateStart = Carbon::parse(date('Y-m-d H:i:s', strtotime($getRiwayatPasienOralScreening->datetime)));
            $dateNow = Carbon::now();

            $diff = $dateStart->diffInMonths($dateNow);
            if ($diff <= 3) {
                $response = array(
                    'status' => true,
                    'message' => 'Data ditemukan.',
                    'data' => $getRiwayatPasienOralScreening,
                    'selisih' => $diff,
                );
            } else {
                $response = array(
                    'status' => false,
                    'message' => 'Data ditemukan.',
                    'data' => $getRiwayatPasienOralScreening,
                    'selisih' => $diff,
                );
            }
        } else {
            $response = array(
                'status' => false,
                'message' => 'Data tidak ditemukan.',
                'data' => $getRiwayatPasienOralScreening,
            );
        }

        return response()->json($response);
    }

    public function detailKunjunganPasien(Request $request, LogIgdRepository $logIgdRepository)
    {
        $data['dataPendaftaran']    = LogPendaftaran::where('id', '=', $request->id)->first();
        $data['instalasi']          = MasterUnit::all();
        $data['dokter']             = Karyawan::where('tipe', '=', 'Dokter')->get();
        $form = array();
        foreach ($data['dataPendaftaran']->riwayat_pasien as $dataForm) {
            switch ($dataForm->log_type) {
                case 'IGD':
                    $igdResponse = new IgdFormResponse($logIgdRepository->getLogIgd($dataForm->log_id));
                    $form[] = $igdResponse->toView();
                    break;
                case 'Oral Screening':
                    $data['dataDetail'] = LogOralScreening::where('id', '=', $dataForm->log_id)->first();
                    $form[] = View::make('pages.oral_screening.form_oral_screening', $data);
                    break;
                default:
                // echo "Your favorite color is neither red, blue, nor green!";
            }
        }
        $data['form'] = $form;

        return view('pages.pasien.form_kunjungan_pasien', $data);
    }
}
