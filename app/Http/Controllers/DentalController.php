<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DentalController extends Controller
{
    public function list () {
        return view('pages.dental.transaction_dental');
    }

    public function index () {
        return view('pages.dental.pendaftaran');
    }
}
