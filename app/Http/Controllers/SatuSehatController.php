<?php

namespace App\Http\Controllers;

use App\LogResponBundleSatuSehat;
use App\Repositories\LogResponseBundleSatuSehatRepository;
use App\Repositories\SatuSehatRepository;
use App\SatuSehat;
use App\Services\DatatableService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use App\Http\Traits\SatuSehatTraits;

class SatuSehatController extends Controller
{
    use SatuSehatTraits;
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

            $this->retryService($request->uuid);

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
            ->filterColumn('nama_pasien', function ($query, $keyword) {
                $query->where('log_satu_sehat.nama_pasien', 'LIKE', '%' . $keyword . '%');
            })
            ->filterColumn('nomor_rm', function ($query, $keyword) {
                $query->where('pasien.nomor_rm', 'LIKE', '%' . $keyword . '%');
            })
            ->filterColumn('nomor_pendaftaran', function ($query, $keyword) {
                $query->where('log_pendaftaran.nomor_pendaftaran', 'LIKE', '%' . $keyword . '%');
            })
            ->addColumn(
                    'created_at',
                    function ($data) {
                        return Carbon::parse($data->created_at)->locale('id')->isoFormat('Do MMMM YYYY');
                    }
                )
                ->addColumn(
                    'action',
                    function ($data) {
                        if ($data->status === 'skip' && $data->logPendaftaran) {
                            $button = '<div class="btn-group">
                                            <button class="btn btn-info btn-xs" id="btn-edit" data-id="' . $data->logPendaftaran->id . '">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </div>';
                            return $button;
                        }
                    }
                )
            ->addIndexColumn()
            ->make(true);
    }
}
