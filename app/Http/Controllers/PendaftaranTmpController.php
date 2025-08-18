<?php

namespace App\Http\Controllers;

use App\LogPendaftaran;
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
use App\LogPendaftaranTemp;
use App\Repositories\PasienRepository;
use App\Services\PendaftaranService;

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
        return view('pages.pendaftaran.pendaftaran_online_tabs', $data);
    }

    public function create(Request $request)
    {
        if (!empty($request->pasien_id)) {
            $pendaftaranTemp = LogPendaftaranTemp::create(
                [
                    'nomor_pendaftaran' => $this->createNomorPendaftaran(),
                    'pasien_id'         => $request->pasien_id,
                    'nomor_rm'          => ($request->nomor_rm == 'null' ? '' : $request->nomor_rm),
                    'datetime'          => $request->tanggal_kunjungan,
                    'user_id'           => $request->pasien_id,
                    'unit_id'           => $request->unit_id
                ]
            );

            $response = array(
                'status'    => true,
                'message'   => 'Pendaftaran sukses.',
                'data'      => $pendaftaranTemp,
                'note'      => ''
            );
        } else {
            if (empty($request->nik_pasien)) {
                $response = array(
                    'status'    => false,
                    'message'   => 'Mohon masukan nomor identitas anda',
                    'note'      => ''
                );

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
                        'telp'              => $request->telp,
                        'ktp'               => ((!empty($request->nik_pasien)) ? $request->nik_pasien : ''),
                        'sim'               => ((!empty($request->sim)) ? $request->sim : ''),
                        'passport'          => ((!empty($request->passport)) ? $request->passport : ''),
                        'alergi'            => $request->alergi,
                        'kelurahan_id'      => $request->kelurahan_id,
                        'pekerjaan_id'      => $request->pekerjaan_id,
                        'pendidikan_id'     => $request->pendidikan_id
                    ]
                );

                $pendaftaranTemp = LogPendaftaranTemp::create(
                    [
                        'nomor_pendaftaran' => $this->createNomorPendaftaran(),
                        'pasien_id'         => $PasienTemp->id,
                        'nomor_rm'          => '',
                        'datetime'          => $request->tanggal_kunjungan,
                        'user_id'           => $PasienTemp->id,
                        'unit_id'           => $request->unit_id
                    ]
                );

                $response = array(
                    'status'    => true,
                    'message'   => 'Pendaftaran sukses.',
                    'data'      => $pendaftaranTemp,
                    'note'      => ''
                );
            }
        }

        return response()->json($response);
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
            ->with('logPendaftaranToday.master_unit')
            ->first();

        if (!empty($data_detail_pasien)) {
            $response   = array(
                'status'    => true,
                'message'   => 'Data ditemukan.',
                'data'      => $data_detail_pasien
            );
        } else {
            $data_detail_pasien_temp = PasienTemp::where('deleted_at', '=', null)
                ->where(
                    function ($query) use ($request) {
                        $query->where('ktp', '=', $request->id);
                        $query->orWhere('sim', '=', $request->id);
                        $query->orWhere('passport', '=', $request->id);
                    }
                )
                ->with('logPendaftaranToday.master_unit')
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

    protected function createNomorPendaftaran()
    {
        $defaultFormat = date('ymd-');
        $getLastNomorPendaftaran = DB::table('log_pendaftaran_temp')->select(DB::raw('IFNULL(MAX(nomor_pendaftaran),0) as id_max'))
            ->where('nomor_pendaftaran', 'like', '%' . $defaultFormat . '%')
            ->first();
        $resultNewNomorPendaftaran = $defaultFormat . str_pad(((int) (substr($getLastNomorPendaftaran->id_max, -4)) + 1), 4, '0', STR_PAD_LEFT);

        return $resultNewNomorPendaftaran;
    }

    public function getDataPendaftaranOnline(Request $request)
    {
        if ($request->ajax()) {
            if ($request->tanggal_awal_online != '' && $request->tanggal_akhir_online != '') {
                $dataPendaftaranOnline = LogPendaftaranTemp::where(DB::raw('LEFT(datetime, 10)'), '>=', date('Y-m-d', strtotime($request->tanggal_awal_online)))
                    ->where(DB::raw('LEFT(datetime, 10)'), '<=', date('Y-m-d', strtotime($request->tanggal_akhir_online)))
                    ->where('deleted_at', '=', null)->get();
            } else {
                $today = Carbon::now();
                $dataPendaftaranOnline = LogPendaftaranTemp::whereYear('datetime', '=', $today->year)
                    ->whereMonth('datetime', '=', $today->month)
                    ->whereDay('datetime', '=', $today->day)
                    ->where('deleted_at', '=', null)->get();
            }
            return Datatables::of($dataPendaftaranOnline)
                ->addColumn(
                    'action',
                    function ($dataPendaftaranOnline) {
                        return $dataPendaftaranOnline->action_button;
                    }
                )
                ->addIndexColumn()
                ->make(true);
        }
    }

    public function importDataToPendaftaran(Request $request, PasienRepository $pasienRepository, PendaftaranService $pendaftaranService)
    {
        try {
            DB::beginTransaction();
            $dataPendaftaranOnline = LogPendaftaranTemp::where('id', '=', $request->id)->with('pasienTemp')->first();

            if (empty($dataPendaftaranOnline->nomor_rm) || $dataPendaftaranOnline->nomor_rm == '') {
                $dataPasienPendaftaranOnline = PasienTemp::where('id', '=', $dataPendaftaranOnline->pasien_id)->first();
                $pasienId = $pasienRepository->importData($dataPasienPendaftaranOnline);
                if ($pasienId) {
                    $createPendaftaran = $pendaftaranService->importData($dataPendaftaranOnline, $pasienId);
                }
            } else {
                $createPendaftaran = $pendaftaranService->importData($dataPendaftaranOnline, $dataPendaftaranOnline->pasien_id);
            }
            LogPendaftaranTemp::where('id', '=', $request->id)->update(
                [
                    'status' => 'Done'
                ]
            );
            DB::commit();
            if ($createPendaftaran) {
                $response = [
                    'status' => true,
                    'message' => 'Import data sukses'
                ];
            } else {
                $response = [
                    'status' => false,
                    'message' => 'Import data gagal'
                ];
            }
        } catch (\Exception $e) {
            DB::rollback();
            $response = [
                'status' => false,
                'message' => $e->getMessage()
            ];
        }

        return response()->json($response);
    }

    public function cetak(Request $request)
    {
        $data['data'] = LogPendaftaranTemp::where('id', $request->id)->first();
        $filename                       = 'Formulir_Pendaftaran_Online_' . date('YmdHis') . '.pdf';
        $content        = view('pages.printTemplate.print_pendaftaran_online', $data)->render();
        $html2pdf       = new Html2Pdf('P', 'BUSINESS_CARD_ISO7810', 'en');
        if (ob_get_contents()) ob_end_clean();
        $html2pdf->writeHTML($content);
        if (isset($request->dl)) {
            $html2pdf->output($filename, 'D');
        } else {
            $html2pdf->output($filename);
        }
    }
}
