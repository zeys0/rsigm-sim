<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;

use Yajra\DataTables\Facades\DataTables;

use App\Http\Responses\SpesialisFormResponse;

use App\Models\ListSpesialis;

use App\MasterTindakan;
use App\MasterSpesialis;
use App\MasterSpesialisTindakan;
use App\MasterTarif;
use App\Users;

use App\Repositories\LogSpesialisRepository;
use App\Repositories\RiwayatPasienRepository;

use App\Services\DatatableService;
use App\Services\SpesialisService;

class SpesialisController extends Controller
{
    public function index()
    {
        return view('pages.spesialis.spesialis_list');
    }

    public function show($id, LogSpesialisRepository $logSpesialisRepository, RiwayatPasienRepository $riwayatPasienRepository)
    {
        $spesialis = $logSpesialisRepository->get($id);

        return new SpesialisFormResponse(
            $spesialis,
            $riwayatPasienRepository->get('Spesialis', $id)
        );
    }

    public function update(Request $request, SpesialisService $spesialisService)
    {
        return $spesialisService->update($request);
    }

    public function indexHalaman()
    {
        $tindakanList = cache()->remember('all_tindakan_id_type_tindakan', now()->addHours(24), function() {
            return MasterTindakan::select('id', 'type', 'tindakan')->get();
        });
        return view('pages.spesialis.halaman_spesialis', compact('tindakanList'));
    }

    public function dataHalaman()
    {
        $dataHalamanSpesialis = DB::table('master_spesialis as ms')
            ->select('ms.id', 'ms.kode', 'ms.nama')
            ->selectRaw('COUNT(mst.master_spesialis_id) as master_spesialis_tindakan_count')
            ->join('master_spesialis_tindakan as mst', 'ms.id', '=', 'mst.master_spesialis_id')
            ->join('master_tindakan as mt', 'mt.id', '=', 'mst.master_tindakan_id')
            ->where('mt.deleted_at', null)
            ->groupBy('ms.id', 'mst.master_spesialis_id', 'ms.kode', 'ms.nama');

        return DataTables::of($dataHalamanSpesialis)
            ->addColumn(
                'action',
                function ($data) {
                    return  '<div class="btn-group">
                                <button type="button" id="btn-ubah" class="btn btn-xs btn-warning"
                                    data-id="' . $data->id . '"
                                    data-kode="' . $data->kode . '"
                                    data-nama="' . $data->nama . '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger"
                                    data-id="' . $data->id . '"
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
        $data = MasterSpesialisTindakan::where('master_spesialis_id', $request->id)->with('masterTindakan')->get('master_tindakan_id');
        $result = [
            'data' => $data
        ];

        return response()->json($result);
    }

    public function deleteHalaman(Request $request)
    {
        try {

            DB::beginTransaction();
            $checkDataRelasi = Users::where('spesialis_id', $request->id)->count();
            if ($checkDataRelasi > 0) {
                $response = [
                    'status'  => false,
                    'message' => 'Data yang akan terhapus telah teralasi dengan data lain'
                ];
                return response()->json($response);
            }
            MasterSpesialis::where('id', $request->id)->delete();
            MasterSpesialisTindakan::where('master_spesialis_id', $request->id)->delete();

            DB::commit();
            $response = [
                'status' => true,
                'message' => 'Berhasil menghapus data'
            ];
        } catch(\Exception $e) {
            DB::rollback();
            $response = [
                'status' => false,
                'message' => 'Gagal menghapus data'
            ];
            throw $e;
        }

        return response()->json($response);
    }

    public function dataTindakanSpesialis(Request $request)
    {
        $dokterInfo  = null;
        $isDokterSpesialist = array();
        $isUnitSpesialist = array();
        if($request->tenagaMedisId == '') { // berarti tidak ada tenaga medis (untuk lab dental)
            $listTarifTindakan = MasterTarif::where('tindakan_id', $request->tindakanId)
                ->where('tarif_jenis_id', 1) // Jenis Tarif untuk Umum adalah 1
                ->where('deleted_at', null)
                ->with(['jenisTarif', 'masterTindakan'])
                ->first();
        }
        else {
            $dokterInfo  = Users::where('id', $request->tenagaMedisId)->first();
            $isDokterSpesialist = DB::select(
                "SELECT mst.master_spesialis_id
                FROM users u
                    INNER JOIN master_spesialis ms ON u.spesialis_id=ms.id
                    INNER JOIN master_spesialis_tindakan mst ON mst.master_spesialis_id=ms.id
                WHERE u.id=$request->tenagaMedisId AND mst.master_tindakan_id=$request->tindakanId
                    AND mst.deleted_at IS NULL;"
            );
            $isUnitSpesialist = DB::select(
                "SELECT id FROM master_unit WHERE tarif_jenis_id = 2 AND deleted_at IS NULL;"
            );

            // Pengecekan syarat spesialis
            if ($dokterInfo->tipe == 'Mahasiswa') {
                $listTarifTindakan = MasterTarif::where('tindakan_id', $request->tindakanId)
                    ->where('tarif_jenis_id', 3) // Jenis Tarif untuk DGM adalah 3
                    ->where('deleted_at', null)
                    ->with(['jenisTarif', 'masterTindakan'])
                    ->first();
            } else {
                if ($dokterInfo->spesialis_id == null) {
                    $listTarifTindakan = MasterTarif::where('tindakan_id', $request->tindakanId)
                        ->where('tarif_jenis_id', 1) // Jenis Tarif untuk Umum adalah 1
                        ->where('deleted_at', null)
                        ->with(['jenisTarif', 'masterTindakan'])
                        ->first();
                } else {
                    if (count($isDokterSpesialist)>0 && count($isUnitSpesialist)>0) {
                        // kedua syarat terpenuhi maka spesialist
                        $listTarifTindakan = MasterTarif::where('tindakan_id', $request->tindakanId)
                            ->where('tarif_jenis_id', 2) // Jenis Tarif untuk Spesialis adalah 1
                            ->where('deleted_at', null)
                            ->with(['jenisTarif', 'masterTindakan'])
                            ->first();
                    } else {
                        $listTarifTindakan = MasterTarif::where('tindakan_id', $request->tindakanId)
                            ->where('tarif_jenis_id', 1) // Jenis Tarif untuk Umum adalah 1
                            ->where('deleted_at', null)
                            ->with(['jenisTarif', 'masterTindakan'])
                            ->first();
                    }
                }
            }
        }

        $response = [
            'isDokterSpesialis' => count($isDokterSpesialist)>0 ? TRUE : FALSE,
            'checkDokterSpesialis' => $isDokterSpesialist,
            'isUnitSpesialis' => count($isUnitSpesialist)>0 ? TRUE : FALSE,
            'checkUnitSpesialis' => $isUnitSpesialist,
            'dokterInfo' => $dokterInfo,
            'listTarifTindakan' => $listTarifTindakan
        ];
        return response()->json($response);
    }

    public function deleteResep(Request $request, SpesialisService $spesialisService)
    {
        return $spesialisService->deleteResep($request);
    }

    // Page Antrian Spesialis

    public function antrian()
    {
        $data['listSpesialis'] = ListSpesialis::DATA;
        return view('pages.spesialis.antrian', $data);
    }

    public function report()
    {
        $data['listSpesialis'] = ListSpesialis::DATA;
        return view('pages.spesialis.report', $data);
    }

    public function datatables(Request $request, LogSpesialisRepository $logSpesialisRepository)
    {
        $order = $request->order ?? 'desc';
        $status_finalisasi = $request->status_finalisasi ?? 'Ready';
        $pasienId = $request->filter_pasien ?? null;
        $data = $logSpesialisRepository->getInRange($request->tanggal_awal, $request->tanggal_akhir, $request->unit_id, $status_finalisasi, $order, $pasienId);
        return Datatables::of($data)
            ->addColumn(
                'created_at',
                function ($datum) {
                    return Carbon::parse($datum->created_at)->locale('id')->isoFormat('Do MMMM YYYY');
                }
            )
            ->addColumn(
                'action',
                function ($datum){
                    return  '<a href="/pendaftaran/' . $datum->log_pendaftaran_id . '" class="btn btn-xs btn-round btn-success">
                            <i class="la flaticon-search-2"></i>
                        </a>';
                }
            )
            ->addColumn(
                'dokter',
                function ($datum) {
                    if ($datum->dokter==null) {
                        return "-";
                    } else {
                        return optional($datum->dokter)->name;
                    }
                }
            )
            ->addIndexColumn()
            ->make(true);
    }
}
