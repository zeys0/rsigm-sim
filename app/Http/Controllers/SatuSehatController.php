<?php

namespace App\Http\Controllers;

use App\LogResponBundleSatuSehat;
use App\Repositories\LogResponseBundleSatuSehatRepository;
use App\Repositories\SatuSehatRepository;
use App\SatuSehat;
use App\Services\DatatableService;
use Carbon\Carbon;
use Illuminate\Http\Request;
Use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class SatuSehatController extends Controller
{
    public function index()
    {
        $data['app'] = $this->app;
        return view('pages.satusehat.form_satu_sehat', $data);
    }

    public function dataDetail(Request $request)
    {
        $dataDetail = LogResponBundleSatuSehat::where('log_pendaftaran_id',$request->id)
            ->with(['pendaftaran', 'pendaftaran.logSatuSehat'])
            ->first();
        return response()->json($dataDetail);
    }

    public function update(Request $request)
    {
        $updated = SatuSehat::where('id', $request->id)
            ->update(
                [
                    'ktp_pasien' =>$request->ktp_pasien,
                    'nama_pasien' =>$request->nama_pasien,
                    'ktp_nakes' =>$request->ktp_nakes,
                    'nama_nakes' =>$request->nama_nakes
                ]
        );

        if ($updated) {

            // retry
            $curl = curl_init();
            $data = json_encode(array('uuid' => $request->uuid));
            curl_setopt_array($curl, array(
                CURLOPT_URL => "http://103.134.154.246:4000/api/retry",// your preferred url
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => $data,
                CURLOPT_HTTPHEADER => array(
                    // Set here requred headers
                    "content-type: application/json",
                ),
            ));
            $response = curl_exec($curl);
            curl_close($curl);


            return response()->json(
                [
                    'status' => true,
                    'message' => 'Data Berhasil Diubah'
                ]
            );
        } else {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Data Gagal Diubah'
                ]
            );
        }
    }

    public function updateWaktuMulai($uuid)
    {
        $satuSehatRepository = new SatuSehatRepository;
        $waktuDatang = Carbon::now()->toIso8601String();

        try {
            DB::beginTransaction();
            $satuSehatRepository->updateWaktuMulai(
                $uuid,
                $waktuDatang,
            );

            DB::commit();
            $response = [
                'status' => true,
                'message' => 'Form rekam medis pasien siap diisi'
            ];
        } catch (\Exception $e) {
            DB::rollback();
            $response = [
                'status' => false,
                'message' => 'Ada masalah pada sistem'
            ];
            throw $e;
        }

        return response()->json($response);
    }


    public function getLogSatuSehat()
    {
        return view('pages.satusehat.log_satu_sehat');
    }

    public function getData(Request $request, LogResponseBundleSatuSehatRepository $logResponBundleSatuSehat)
    {
        $data = $logResponBundleSatuSehat->getDataLog($request);
        return Datatables::of($data)
            ->addColumn(
                    'created_at',
                    function ($data) {
                        return Carbon::parse($data->created_at)->locale('id')->isoFormat('Do MMMM YYYY');
                    }
                )
                ->addColumn(
                    'action',
                    function ($data) {
                        if ($data->status === 'skip') {
                            $button = '<div class="btn-group">
                                            <button class="btn btn-info btn-xs" id="btn-edit" data-id="' . $data->logPendaftaran->id . '">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </div>';
                            return $button;
                        }
                        // $button = '<div class="btn-group">
                        //                 <button class="btn btn-info btn-xs" id="btn-edit" data-id="' . $data->logPendaftaran->id . '">
                        //                     <i class="fas fa-sync-alt"></i>
                        //                 </button>
                        //             </div>';
                        // return $button;
                    }
                )
            ->addIndexColumn()
            ->make(true);
    }
}
