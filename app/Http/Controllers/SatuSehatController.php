<?php

namespace App\Http\Controllers;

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
        $dataDetail = SatuSehat::fisrt();
        return response()->json($dataDetail);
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
                        if ($data->status_post=='Sukses') {
                            $button = '<div class="btn-group">
                                            <button class="btn btn-info btn-xs" id="btn-edit" disabled>
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </div>';
                            return $button;
                        }
                        $button = '<div class="btn-group">
                                        <button class="btn btn-info btn-xs" id="btn-edit" data-id="' . $data->id . '">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                    </div>';
                        return $button;
                    }
                )
            ->addIndexColumn()
            ->make(true);
    }
}
