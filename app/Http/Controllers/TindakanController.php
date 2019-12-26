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
            $tindakan = MasterTindakan::where('type', 'IGD')->where('deleted_at', null)->latest();
            return DataTables::of($tindakan)
                ->addColumn( 
                    'action', 
                    function ($tindakan) {
                        $button = '<a href="' . route('tindakan.edit', $tindakan['id']) . '" class="btn btn-success btn-sm"><i class="fas fa-pencil-alt"></i></a>';
                        $button .= '&nbsp;&nbsp;&nbsp;<button type="button" class="btn btn-sm btn-danger btn-delete" name="edit" data-id="' . $tindakan['id'] . '" data-token="' . csrf_token() . '"><i class="fas fa-trash"></i></button>           
                                    <script>
                                        $(\'.btn-delete\').on(\'click\', function () {
                                        var id = $(this).data("id");
                                        var token = $(this).data("token");
                                        swal({
                                            title: \'Apakah Anda yakin menghapusnya?\',
                                            type: \'info\',
                                            icon: \'info\',
                                            showCancelButton: true,
                                            showLoaderOnConfirm: true,
                                            buttons: {
                                                cancel: {
                                                    visible: true,
                                                    text: \'Tidak\',
                                                    className: \'btn btn-warning\'
                                                },
                                                confirm: {
                                                    text: \'Hapus\',
                                                    className: \'btn btn-success\'
                                                }
                                            }
                                        }).then((Confirm) =>{
                                            if(Confirm){
                                                $.ajax({
                                                    headers: { \'X-CSRF-TOKEN\': $(\'meta[name="csrf-token"]\').attr(\'content\') },
                                                    url: "tindakan/" + id,
                                                    type: "DELETE",
                                                    dataType: "JSON",
                                                    data: {
                                                        "id": id,
                                                        "_method": "DELETE",
                                                        "_token": token,
                                                    },
                                                    success: function ()
                                                    {
                                                        swal({
                                                            title: "data berhasil dihapus",
                                                            type: "success",
                                                            icon: "success",
                                                            timer: 3000
                                                        });
                                                        location.reload();
                                                    },
                                                    fail: function ()
                                                    {
                                                        swal({
                                                            title: "data gagal dihapus",
                                                            type: "error",
                                                            icon: "error",
                                                            timer: 3000
                                                        });
                                                        location.reload();
                                                    },
                                                    
                                                });
                                            }
                                        });
                                    });
                                    </script>';
                        return $button;
                    }
                )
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

        $logTindakan->type = 'IGD';
        $logTindakan->tindakan = $request['tindakan'];
        $logTindakan->master_unit_id = 0;
        $logTindakan->harga = $request['harga'];
        $logTindakan->created_at = now();
        $logTindakan->updated_at = now();
        $store = $logTindakan->save();

        if ($store) {
            return redirect()->route('tindakan.index')->with('success', 'Data berhasil ditambahkan');
        } else {
            return redirect()->route('tindakan.index')->with('error', 'Data gagal ditambahkan');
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

        $logTindakan->type = 'IGD';
        $logTindakan->tindakan = $request['tindakan'];
        $logTindakan->master_unit_id = 0;
        $logTindakan->harga = $request['harga'];
        $logTindakan->updated_at = now();
        $update = $logTindakan->save();

        if ($update) {
            return redirect()->route('tindakan.index')->with('success', 'Data berhasil disunting');
        } else {
            return redirect()->route('tindakan.index')->with('error', 'Data gagal disunting');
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
