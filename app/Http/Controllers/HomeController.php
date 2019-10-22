<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Pasien;

class HomeController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function testForm(Request $request)
    {
        $data['pasien'] = Pasien::where('id', '=', $request->id)->first();

        return view('pages.pasien.form_kunjungan_pasien', $data);
    }
}
