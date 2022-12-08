<?php

namespace App\Http\Controllers;

use App\MasterDirektur;
use Illuminate\Http\Request;

class MasterDirekturController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $direktur = MasterDirektur::get();
        // dd($direktur->first());

        if ($direktur->count() == 0) {
            $direktur = [
                'id' => 0,
                'nama' => ''
            ];
            $direktur = json_decode(json_encode($direktur));
        } else {
            $direktur = $direktur->first();
        }


        return view('pages.pengaturan.nama_direktur', compact('direktur'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        if ($request->id == 0) {
            $namaDirektur = MasterDirektur::create(
                [
                    'nama' => $request->nama
                ]
            );
        } else {
            $namaDirektur = MasterDirektur::where('id', $request->id)
                ->update(
                    [
                        'nama' => $request->nama
                    ]
                );
        }

        if ($namaDirektur) {
            $response   = array(
                'id'      => $request->id == 0 ? $namaDirektur->id : $request->id,
                'status'    => true,
                'message'   => 'Update data sukses.'
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Update data gagal.'
            );
        }
        return response()->json($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
