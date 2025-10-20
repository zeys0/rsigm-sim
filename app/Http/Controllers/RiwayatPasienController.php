<?php

namespace App\Http\Controllers;

use App\LogKlinikIntegrasi;
use App\LogPendaftaran;
use App\LogSpesialis;
use App\Models\LogType;
use Illuminate\Http\Request;
use App\RiwayatPasien;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;

class RiwayatPasienController extends Controller
{
    public function dataRiwayatPasien(Request $request)
    {
        $data = RiwayatPasien::with('pasien')
            ->where('pasien_id', '=', $request->id);

        return Datatables::of($data)
            ->addColumn(
                'action',
                function ($data) {
                    return  '<a class="btn m-btn m-btn--hover-brand m-btn--icon'.
                                'm-btn--icon-only m-btn--pill btn-sm" data-kode="'.$data->id.'">
                                <i class="fa fa-pencil-alt"></i>
                            </a>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function getRiwayatPelayanan(Request $request)
    {
        $data = LogPendaftaran::where('pasien_id', $request->pasien_id)->latest()->get();
        return Datatables::of($data)
            ->addColumn(
                'tanggal',
                function ($data) {
                    return Carbon::parse($data->created_at)->locale('id')->isoFormat('Do MMMM YYYY');
                }
            )
            ->addColumn(
                'subjective',
                function ($data) {
                    $info = json_decode($data->logDetail->information);
                    return (isset($info->subjective)) ? implode("<br>", explode("\r\n", $info->subjective)) : 'Belum ada data';
                }
            )
            ->addColumn(
                'objective',
                function ($data) {
                    $info = json_decode($data->logDetail->information);
                    return (isset($info->objective)) ? implode("<br>", explode("\r\n", $info->objective)) : 'Belum ada data';
                }
            )
            ->addColumn(
                'keterangan',
                function ($data) {
                    $info = json_decode($data->logDetail->information);
                    return (isset($info->keterangan)) ? implode("<br>", explode("\r\n", $info->keterangan)) : 'Belum ada data';
                }
            )
            ->addColumn(
                'assesment',
                function ($data) {
                    $result = '';
                    foreach ($data->icd10 as $icd10){
                        $result .= $icd10->kode_icd10 . ' - ' . $icd10->nama_icd10 . '<br>';
                    }

                    return $result;
                }
            )
            ->addColumn(
                'planning',
                function ($data) {
                    $result = '';
                    foreach ($data->icd9 as $icd9){
                        $result .= $icd9->kode_icd9 . ' - ' . $icd9->nama_icd9 . '<br>';
                    }

                    return $result;
                }
            )
            ->addColumn(
                'unit',
                function ($data) {
                    return $data->masterUnit->unit;
                }
            )
            ->addColumn(
                'radiologi',
                function ($data) {
                    $result = '';
                    foreach($data->log_radiologi as $radiologi) {
                        foreach($radiologi->radiologiImages as $image) {
                            $result .= '<button onclick="window.open(\'' . asset('images/radiologi/full/full-' . $image->image) . '\')" type="button" class="btn btn-grey btn-xs"><i class="fa fa-image"></i></button>';
                        }
                    }

                    return $result;
                }
            )
            ->addColumn(
                'resep',
                function ($data) {
                    $result = '';
                    if (isset($data->logResep->resep_detail)) {
                        $result .= '<ul>';
                        foreach ($data->logResep->resep_detail as $resepDetail){
                            $result .= '<li>' . $resepDetail->nama_obat . '</li>';
                        }
                        $result .= '</ul>';
                    }

                    return $result;
                }
            )
            ->addColumn(
                'action',
                function ($data) {
                    return "<a href='". url('pendaftaran/' . $data->id) ."' class='btn btn-info btn-xs' target='_blank'><i class='fas fa-search'></i></a>";
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action', 'assesment', 'planning', 'objective', 'radiologi', 'resep'])
            ->make(true);
    }

    public function showRiwayatPelayanan(Request $request)
    {
        $pasien_id = $request->pasienId;
        return view('components.base_table_riwayat', compact('pasien_id'));
    }
}
