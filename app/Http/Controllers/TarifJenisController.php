<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\MasterJenisTarifRepository;

class TarifJenisController extends Controller
{
    public function index()
    {
        return view('pages.tarif_jenis.index_tarifjenis');
    }

    public function getData(MasterJenisTarifRepository $masterjenisrepository)
    {
        return $masterjenisrepository->getDataJenisTarif();
    }

    public function createData(Request $request, MasterJenisTarifRepository $masterjenisrepository)
    {
        $res = $masterjenisrepository->createJenisTarif($request);
        return response()->json($res);
    }

    public function editData(Request $request, MasterJenisTarifRepository $masterjenisrepository)
    {
        $res = $masterjenisrepository->editJenisTarif($request);
        return response()->json($res);
    }

    public function deleteData(Request $request, MasterJenisTarifRepository $masterjenisrepository)
    {
        $res = $masterjenisrepository->deleteJenisTarif($request);
        return response()->json($res);
    }

}
