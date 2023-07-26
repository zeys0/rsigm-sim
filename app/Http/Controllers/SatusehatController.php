<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SatusehatController extends Controller
{
    public function index()
    {
        $data['app'] = $this->app;
        return view('pages.satusehat.form_satu_sehat', $data);
    }
}
