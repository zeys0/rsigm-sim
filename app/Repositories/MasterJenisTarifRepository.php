<?php

namespace App\Repositories;

use App\MasterJenisTarif;
use DB;
use Illuminate\Http\Request;

class MasterJenisTarifRepository
{
    public function getAllJenisTarif()
    {
        return MasterJenisTarif::all();
    }
}
