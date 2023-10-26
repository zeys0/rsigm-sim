<?php

namespace App\Http\Controllers;

use App\Location;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class SatuSehatController extends Controller
{
    public function index()
    {
        $data['app'] = $this->app;
        return view('pages.satusehat.form_satu_sehat', $data);
    }

}
