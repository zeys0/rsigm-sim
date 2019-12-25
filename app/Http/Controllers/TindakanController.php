<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\MasterTindakan;
use DataTable;
use Yajra\DataTables\Facades\DataTables;

class TindakanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        if ($request->ajax()) {
            $tindakan = MasterTindakan::all()->where('log_type', '=', 'IGD');
            return DataTables::of($tindakan)
                ->addColumn('action', function ($tindakan) {
                    $button = '<a href="' . route('tindakan.edit', $tindakan->id) . '" class="btn btn-success btn-sm">Sunting</a>';
                    $button .= '&nbsp;&nbsp;&nbsp;<form method="post" action="' . route('tindakan.destroy', $tindakan->id) . '">
                    &#64;csrf
                    &#64;method&#40;&#39;delete&#39;&#41;<button type="submit" class="btn btn-sm btn-danger" name="edit">Hapus</button></form>';
                    return $button;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('pages.tindakan.umum.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.tindakan.umum.create');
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

        $logTindakan->log_type = 'IGD';
        $logTindakan->tindakan = $request['tindakan'];
        $logTindakan->master_unit_id = 0;
        $logTindakan->harga = $request['harga'];
        $logTindakan->created_at = now();
        $logTindakan->updated_at = now();
        $logTindakan->save();

        return redirect(route('tindakan.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
        return view('pages.tindakan.umum.edit', compact('tindakan'));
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

        $logTindakan->log_type = 'IGD';
        $logTindakan->tindakan = $request['tindakan'];
        $logTindakan->master_unit_id = 0;
        $logTindakan->harga = $request['harga'];
        $logTindakan->updated_at = now();
        $logTindakan->save();

        return redirect(route('tindakan.index'));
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
        $tindakan->softDeletes();

        return redirect(route('tindakan.index'));
    }
}
