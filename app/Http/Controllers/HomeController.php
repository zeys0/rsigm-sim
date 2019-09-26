<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Pasien;

class HomeController extends Controller
{
    public function __construct()
    {
        
    }

    public function index()
    {
        return view('dashboard');
    }

    public function testForm(Request $request)
    {
        $data['pasien'] = Pasien::where('id', '=', $request->id)->first();
        return view('pasien.form_kunjungan_pasien', $data);
    }

    public function testAddForm()
    {
        return view('pasien.form1');
    }

    public function testAddForm2()
    {
        return view('pasien.form2');
    }
}
