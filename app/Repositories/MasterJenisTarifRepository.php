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
        return MasterJenisTarif::create(
            [
                'nama_tarif_jenis' => $request->nama_tarif_jenis
            ]
        );
    }

    public function editJenisTarif($request)
    {
        return MasterJenisTarif::where('id', '=', $request->id)
            ->update(
                [
                    'nama_tarif_jenis' => $request->nama_tarif_jenis
                ]
            );
    }

    public function deleteJenisTarif($request)
    {
        return MasterJenisTarif::where('id', '=', $request->id)->delete();
    }

    public function getDataJenisTarif()
    {
        $data = MasterJenisTarif::where('deleted_at', '=', null)->get();
        return DataTables::of($data)
            ->addColumn(
                'action',
                function ($data) {
                    return '<div class="btn-group">
                    <button id="btn-ubah" class="btn btn-xs btn-warning"
                        data-id="'              . $data->id           . '"
                        data-nama="'              . $data->nama_tarif_jenis           . '"
                        ><i class="icon-note"></i></button>
                    <button id="btn-hapus" class="btn btn-xs btn-danger"
                        data-id="'              . $data->id         . '"
                        ><i class="icon-trash"></i></button>
                </div>'
                }

            )
            ->addIndexColumn()
            ->make(true);
    }
}
