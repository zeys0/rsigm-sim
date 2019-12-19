<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateRujukanRequest;
use App\MasterUnit;
use App\Repositories\RujukanRepository;
use App\Services\IgdService;
use App\Services\OralScreeningService;
use App\Services\PendaftaranService;
use Auth;
use DB;

class RujukanEksternalController extends Controller
{

    public function index() 
    {
        return view('pages.rujukan.form_rujukan_eksternal');
    }
}
