<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\MasterTindakan;
use DataTable;
use Yajra\DataTables\Facades\DataTables;

class TindakanRawatinapController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $tindakan = MasterTindakan::where('type', 'Rawat Inap')->where('deleted_at', null)->latest();
            return DataTables::of($tindakan)
                ->addColumn('action', function ($tindakan) {
                    $button = '<button class="btn btn-success btn-sm btn-edit" data-id="' . $tindakan->id . '" data-tindakan="' . $tindakan->tindakan . '" data-harga="' . $tindakan->harga . '"><i class="fas fa-pencil-alt"></i></button>';
                    $button .= '&nbsp;&nbsp;&nbsp;<button type="button" class="btn btn-sm btn-danger btn-delete" name="edit" data-id="' . $tindakan['id'] . '" data-token="' . csrf_token() . '"><i class="fas fa-trash"></i></button>';
                    return $button;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('pages.tindakan.rawatinap.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.tindakan.rawatinap.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $logTindakan = new MasterTindakan;

        $logTindakan->type = 'Rawat Inap';
        $logTindakan->tindakan = $request['tindakan'];
        $logTindakan->master_unit_id = 0;
        $logTindakan->harga = $request['harga'];
        $store = $logTindakan->save();

        if ($store) {
            return redirect()->route('rawatinap.index')->with('success', 'Data berhasil ditambahkan');
        } else {
            return redirect()->route('rawatinap.index')->with('error', 'Data gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $tindakan = MasterTindakan::find($id);
        return view('pages.tindakan.rawatinap.edit', compact('tindakan'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $logTindakan = MasterTindakan::find($id);

        $logTindakan->type = 'Rawat Inap';
        $logTindakan->tindakan = $request['tindakan'];
        $logTindakan->master_unit_id = 0;
        $logTindakan->harga = $request['harga'];
        $update = $logTindakan->save();

        if ($update) {
            return redirect()->route('rawatinap.index')->with('success', 'Data berhasil disunting');
        } else {
            return redirect()->route('rawatinap.index')->with('error', 'Data gagal disunting');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $tindakan = MasterTindakan::find($id);
        $tindakan->delete();

        return response()->json(['success' => 'Data berhasil dihapus']);
    }
}
