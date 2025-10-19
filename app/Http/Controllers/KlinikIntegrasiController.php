<?php

namespace App\Http\Controllers;

use App\LogSpesialis;
use App\MasterTindakan;
use App\MasterSpesialis;
use App\MasterSpesialisTindakan;
use App\LogKlinikIntegrasi;

use App\Repositories\LogKlinikIntegrasiRepository;
use App\Repositories\RiwayatPasienRepository;

use App\Services\DatatableService;
use App\Services\KlinikIntegrasiService;

use Illuminate\Http\Request;
use App\Http\Responses\KlinikIntegrasiFormResponse;
use Illuminate\Support\Facades\DB;

use Yajra\DataTables\Contracts\DataTable;
use Yajra\DataTables\Facades\DataTables;

class KlinikIntegrasiController extends Controller
{
    public function index()
    {
        $data['app'] = $this->app;

        return view('pages.klinik_integrasi.trasaction_klinik_integrasi', $data);
    }

    public function getLogKlinikIntegrasi(Request $request, LogKlinikIntegrasiRepository $logKlinikIntegrasiRepository, DatatableService $datatableService)
    {
        $order = $request->order ?? 'desc';
        $status_finalisasi = $request->status_finalisasi ?? 'Ready';
        $pasienId = $request->filter_pasien ?? null;
        $data = $logKlinikIntegrasiRepository->getInRange($request->tanggal_awal, $request->tanggal_akhir, $status_finalisasi, $order, $pasienId);

        return $datatableService->logTransaction(
            $data,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    public function list(Request $request, DatatableService $datatableService, LogKlinikIntegrasiRepository $logKlinikIntegrasiRepository)
    {
        $data = $logKlinikIntegrasiRepository->getInRange($request->tanggal_awal, $request->tanggal_akhir, $request->filter_pasien);

        return $datatableService->logTransaction(
            $data,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    public function show($id, LogKlinikIntegrasiRepository $logKlinikIntegrasiRepository, RiwayatPasienRepository $riwayatPasienRepository)
    {
        $spesialis = $logKlinikIntegrasiRepository->get($id);

        return new KlinikIntegrasiFormResponse(
            $spesialis,
            $riwayatPasienRepository->get('Spesialis', $id)
        );
    }

    /**
     * Update data spesialis.
     *
     * @param Request $request
     * @param KlinikIntegrasiService $klinikIntegrasiService
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, KlinikIntegrasiService $klinikIntegrasiService)
    {
        if (!$klinikIntegrasiService->validate($request)) {
            return response()->json([
                'status' => false,
                'message' => 'Simpan data gagal. Pengguna tidak diizinkan mengubah data persetujuan'
            ]);
        }
        $request = $klinikIntegrasiService->validateRequestPersetujuan($request);
        return $klinikIntegrasiService->update($request);
    }

    public function indexHalaman()
    {
        $tindakanList = MasterTindakan::get(['id', 'type', 'tindakan']);
        return view('pages.spesialis.halaman_spesialis', compact('tindakanList'));
    }

    public function dataHalaman()
    {
        $dataHalamanSpesialis = MasterSpesialis::withCount('masterSpesialisTindakan')
            ->with('masterSpesialisTindakan')->get();
        return DataTables::of($dataHalamanSpesialis)
            ->addColumn(
                'action',
                function ($data) {
                    return     '<div class="btn-group">
                                <button type="button" id="btn-ubah" class="btn btn-xs btn-warning"
                                    data-id="'      . $data->id               . '"
                                    data-kode="'      . $data->kode               . '"
                                    data-nama="'      . $data->nama               . '"
                                    data-namatindakan="'      . $data->nama_tindakan               . '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger"
                                    data-id="'      . $data->id               . '"
                                    ><i class="icon-trash"></i></button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function storeHalaman(Request $request)
    {
        $this->validate(
            $request,
            [
                'kode' => 'required|unique:master_spesialis,kode',
                'nama' => 'required',
            ]
        );

        try {

            DB::beginTransaction();
            $masterSpesialisId = MasterSpesialis::create(
                [
                    'kode'       => $request->kode,
                    'nama'       => $request->nama,
                    'keterangan' => 'Keterangan'
                ]
            )->id;

            for ($i=0; $i<count($request->tindakanList); $i++) {
                MasterSpesialisTindakan::create(
                    [
                        'master_spesialis_id' => $masterSpesialisId,
                        'master_tindakan_id'  => $request->tindakanid[$i],
                    ]
                );
            }
            DB::commit();
            $response = [
                'status' => true,
                'message' => 'Berhasil menyimpan data'
            ];
        } catch(\Exception $e) {
            DB::rollback();
            $response = [
                'status' => false,
                'message' => 'Gagal menyimpan data'
            ];
            throw $e;
        }

        return response()->json($response);

    }

    public function updateHalaman(Request $request)
    {
        try {

            DB::beginTransaction();
            MasterSpesialisTindakan::where('master_spesialis_id', $request->id)->delete();
            MasterSpesialis::where('id', $request->id)->update(
                [
                    'kode' => $request->kode,
                    'nama' => $request->nama
                ]
            );
            for ($i=0; $i<count($request->tindakanList); $i++) {
                MasterSpesialisTindakan::create(
                    [
                        'master_spesialis_id' => $request->id,
                        'master_tindakan_id'  => $request->tindakanid[$i],
                    ]
                );
            }
            DB::commit();
            $response = [
                'status' => true,
                'message' => 'Berhasil menyimpan data'
            ];
        }catch(\Exception $e) {
            DB::rollback();
            $response = [
                'status' => false,
                'message' => 'Gagal menyimpan data'
            ];
            throw $e;
        }

        return response()->json($response);
    }

    public function getDataHalaman(Request $request)
    {
        $data = MasterSpesialisTindakan::where('master_spesialis_id', $request->id)->get('master_tindakan_id');
        $result = [
            'data' => $data
        ];

        return response()->json($result);
    }

    public function deleteHalaman(Request $request)
    {
        try {

            DB::beginTransaction();
            MasterSpesialis::where('id', $request->id)->delete();
            MasterSpesialisTindakan::where('master_spesialis_id', $request->id)->delete();

            DB::commit();
            $response = [
                'status' => true,
                'message' => 'Berhasil menghapus data'
            ];
        } catch(\Exception $e) {
            DB::rollback();
            DB::rollback();
            $response = [
                'status' => false,
                'message' => 'Gagal menghapus data'
            ];
            throw $e;
        }

        return response()->json($response);
    }

    public function deleteResep(Request $request, KlinikIntegrasiService $klinikIntegrasiService)
    {
        return $klinikIntegrasiService->deleteResep($request);
    }

    public function report()
    {
        return view('pages.klinik_integrasi.report_klinik_integrasi');
    }

}
