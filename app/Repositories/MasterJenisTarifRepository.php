<?php

namespace App\Repositories;

use App\MasterJenisTarif;
use DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use Yajra\DataTables\Contracts\DataTable;

class MasterJenisTarifRepository
{
    public function getAllJenisTarif()
    {
        return MasterJenisTarif::all();
    }

    public function createJenisTarif($request)
    {
        if (MasterJenisTarif::where('nama_tarif_jenis', $request->nama_tarif_jenis)->count() == 0) {
            $action = MasterJenisTarif::create(
                [
                    'nama_tarif_jenis' => $request->nama_tarif_jenis,
                    'nama_alias' => $request->nama_alias
                ]
            );
            if ($action) {
                $res = [
                    'status' => true,
                    'message' => 'Berhasil Menambahkan Data',
                    'notes' => '',
                    'icon' => 'success'
                ];
            } else {
                $res = [
                    'status' => false,
                    'message' => 'Gagal Menambahkan Data',
                    'notes' => '',
                    'icon' => 'error'
                ];
            }
        } else {
            $res = [
                'status' => false,
                'message' => 'Nama Jenis Tarif sudah tersedia',
                'notes' => '',
                'icon' => 'error'
            ];
        }

        return $res;
    }

    public function editJenisTarif($request)
    {
        if (MasterJenisTarif::where('nama_tarif_jenis', $request->nama_tarif_jenis)->whereNotIn('id', [$request->id])->count() == 0) {
            $action = MasterJenisTarif::where('id', '=', $request->id)
                ->update(
                    [
                        'nama_tarif_jenis' => $request->nama_tarif_jenis,
                        'nama_alias' => $request->nama_alias
                    ]
                );
            if ($action) {
                $res = [
                    'status' => true,
                    'message' => 'Berhasil Mengedit Data',
                    'notes' => '',
                    'icon' => 'success'
                ];
            } else {
                $res = [
                    'status' => false,
                    'message' => 'Gagal Mengedit Data',
                    'notes' => '',
                    'icon' => 'error'
                ];
            }
        } else {
            $res = [
                'status' => false,
                'message' => 'Nama Jenis Tarif sudah ada',
                'notes' => '',
                'icon' => 'error'
            ];
        }

        return $res;
    }

    public function deleteJenisTarif($request)
    {
        $action = MasterJenisTarif::where('id', '=', $request->id)->delete();
        if ($action) {
            $res = [
                'status' => true,
                'message' => 'Berhasil Menghapus Data',
                'notes' => '',
                'icon' => 'success'
            ];
        } else {
            $res = [
                'status' => false,
                'message' => 'Gagal Menghapus Data',
                'notes' => '',
                'icon' => 'error'
            ];
        }

        return $res;
    }

    public function getDataJenisTarif()
    {
        $data = MasterJenisTarif::where('deleted_at', '=', null)->get();
        return DataTables::of($data)
            ->addColumn(
                'action',
                function ($data) {
                    $disabled = '';
                    if ($data->id <= 6) {
                        $disabled = 'disabled';
                    };
                    return '
                    <div class="btn-group">
                        <button id="btn-ubah" class="btn btn-xs btn-warning btn-ubah"
                            data-id="'              . $data->id           . '"
                            data-nama="'              . $data->nama_tarif_jenis . '"
                            data-alias="'              . $data->nama_alias . '"
                            ><i class="icon-note"></i></button>
                        <button id="btn-hapus" class="btn btn-xs btn-danger btn-hapus"'.$disabled.'
                            data-id="'              . $data->id . '"
                            ><i class="icon-trash"></i></button>
                    </div>';
                }

            )
            ->addIndexColumn()
            ->make(true);
    }
}
