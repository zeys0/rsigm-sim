<?php

namespace App\Http\Controllers;

use App\Http\Responses\RadiologiFormResponse;
use App\RadiologiImage;
use App\Repositories\LogRadiologiRepository;
use App\Repositories\RiwayatPasienRepository;
use App\Services\DatatableService;
use App\Services\RadiologiService;
use Illuminate\Http\Request;
use App\MasterTindakan;
use Yajra\DataTables\Facades\DataTables;
use App\LogRadiologi;

class RadiologiController extends Controller
{
    public function index()
    {
        return view('pages.radiologi.antrian_radiologi');
    }

    public function report()
    {
        $teknikRadiologiList = MasterTindakan::where('type', '=', 'Radiologi')->get();
        return view('pages.radiologi.report_radiologi', compact('teknikRadiologiList'));
    }

    public function listAntrian(Request $request, DatatableService $datatableService, LogRadiologiRepository $logRadiologiRepository)
    {
        if ($request->status_finalisasi == "All") {
            $data = $logRadiologiRepository->getByDate();
        } else {
            $data = $logRadiologiRepository->getByDateWithStatus($request->status_finalisasi);
        }

        return $datatableService->logTransaction(
            $data,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    public function list(Request $request, DatatableService $datatableService, LogRadiologiRepository $logRadiologiRepository)
    {
        if ($request->status_finalisasi == "All" && $request->jenis_pemeriksaan == "semua") {
            $data = $logRadiologiRepository->getInrange($request->tanggal_awal, $request->tanggal_akhir);
        } else if ($request->status_finalisasi == "All") {
            $data = $logRadiologiRepository->getInRangeWithStatusPemeriksaan($request->tanggal_awal, $request->tanggal_akhir, $request->jenis_pemeriksaan);
        }


        return $datatableService->logTransaction(
            $data,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    public function show($id, LogRadiologiRepository $logRadiologiRepository, RiwayatPasienRepository $riwayatPasienRepository)
    {
        $radiologi = $logRadiologiRepository->get($id);
        $radiologi_image = $logRadiologiRepository->getImage($id);

        return new RadiologiFormResponse(
            $radiologi,
            $radiologi_image,
            $riwayatPasienRepository->get('Radiologi', $id)
        );
    }

    /**
     * Update Baru Upload Gambar.
     *
     * @param \Illuminate\Http\Request      $request          request 
     * @param App\Services\RadiologiService $radiologiService Get Radiologi Service
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, RadiologiService $radiologiService)
    {
        $radiologiService->update($request);

        $response = array(
            'status' => true,
            'message' => 'Update data sukses.',
            'note' => '',
        );

        return response()->json($response);
    }

    public function deleteImage(Request $request)
    {
        $resultDelete = RadiologiImage::where('id', '=', $request->id)->delete();

        if ($resultDelete) {
            $response   = array(
                'status'    => true,
                'message'   => 'Hapus data sukses.'
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Hapus data gagal.'
            );
        }
        return response()->json($response);
    }

    public function teknikRadiologiIndex(Request $request)
    {
       
        if ($request->ajax()) {
            
            $dataTeknikRadiologi = MasterTindakan::where([
                    ['deleted_at', '=', null],
                    ['type', '=', 'Radiologi']
                ])->get();
            
            return Datatables::of($dataTeknikRadiologi)
                ->addColumn(
                    'action',
                    function ($dataTeknikRadiologi) {
                        $button = '<div class="btn-group">
                                        <button class="btn btn-warning btn-xs btn-edit"
                                            data-id="'          . $dataTeknikRadiologi->id      . '"
                                            data-kode_tindakan="'        . $dataTeknikRadiologi->kode_tindakan    . '"
                                            data-tindakan="'        . $dataTeknikRadiologi->tindakan    . '"
                                            data-harga="'       . $dataTeknikRadiologi->harga   . '"
                                            data-tipe="'        . $dataTeknikRadiologi->tipe    . '">
                                        <i class="icon-note"></i></button>
                                        <button class="btn btn-xs btn-danger btn-delete"
                                            data-id="'          . $dataTeknikRadiologi->id         . '"
                                            data-token="'       . csrf_token()          . '">
                                        <i class="icon-trash"></i></button>
                                    </div>';
                        return $button;
                    }
                )
                ->rawColumns(['action'])
                ->addIndexColumn()
                ->make(true);
        }

        return view('pages.radiologi.teknikRadiologi');
    }

    public function teknikRadiologiStore(Request $request)
    {
        $checkKode = MasterTindakan::where('kode_tindakan', '=', $request->kode)->count();
        
        if ($checkKode == 0) {
            $storeTeknikRadiologi = MasterTindakan::create(
                [
                    'kode_tindakan' => $request->kode_tindakan,
                    'tindakan' => $request->tindakan,
                    'type' => 'Radiologi',
                    'tipe' => $request->tipe,
                    'harga' => $request->harga,
                ]
            );

            if ($storeTeknikRadiologi) {
                $response = [
                    'status' => true,
                    'message' => 'Data berhasil ditambahkan'
                ];
            } else {
                $response = [
                    'status' => false,
                    'message' => 'Data gagal ditambahkan'
                ];
            }
        } else {
            $response = [
                'status' => false,
                'message' => 'Kode sudah tersedia'
            ];
        }

        return response()->json($response);
    }

    public function teknikRadiologiUpdate(Request $request)
    {
        $checkKode = MasterTindakan::where('kode_tindakan', '=', $request->kode)
            ->where('id', '<>', $request->id)->count();

        if ($checkKode == 0) {
            $updateTeknikRadiologi = MasterTindakan::find($request->id)->update(
                [
                    'kode_tindakan' => $request->kode_tindakan,
                    'tindakan' => $request->tindakan,
                    'type' => 'Radiologi',
                    'tipe' => $request->tipe,
                    'harga' => $request->harga,
                ]
            );

            if ($updateTeknikRadiologi) {
                $response = [
                    'status' => true,
                    'message' => 'Data berhasil disimpan'
                ];
            } else {
                $response = [
                    'status' => false,
                    'message' => 'Data gagal disimpan'
                ];
            }
        } else {
            $response = [
                'status' => false,
                'message' => 'Kode sudah tersedia'
            ];
        }

        return response()->json($response);
    }

    public function teknikRadiologiDelete(Request $request)
    {
        $checkLink = LogRadiologi::where('teknik_radiologi_id', '=', $request->id)->count();

        if ($checkLink == 0) {
            $deleteTeknikRadiologi = MasterTindakan::find($request->id)->delete();

            if ($deleteTeknikRadiologi) {
                $response = [
                    'status' => true,
                    'message' => 'Data berhasil dihapus'
                ];
            } else {
                $response = [
                    'status' => false,
                    'message' => 'Data gagal dihapus'
                ];
            }
        } else {
            $response = [
                'status' => false,
                'message' => 'Data tidak bisa dihapus. Masih digunakan pada log radiologi'
            ];
        }

        return response()->json($response);
    }
}
