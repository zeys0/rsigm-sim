<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RawatInapController extends Controller
{
    public function create()
    {
        $json = Storage::get('forms/rawat_inap.json');
        $form = json_decode($json, true);

        return view('rawat_inap.form', compact('form'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ke_bagian' => 'required|string|max:255',
            'ruangan'   => 'required|string',
            'indikasi_medis' => 'required|string',
            'diagnosa' => 'required|string',
            'tindakan' => 'required|string',
        ]);


        return back()->with('success', 'Data berhasil disimpan!');
    }
}
