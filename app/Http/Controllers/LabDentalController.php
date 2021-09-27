<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LabDentalController extends Controller
{
    public function update(Request $request)
    {
        $labDentalId = $request->lab_dental_id;
        $information = array_filter($request->all());
        $log_pendaftaran_id = $request->log_pendaftaran_id;
        unset($information['_token']);
        unset($information['_method']);
        unset($information['lab_dental_id']);
        dd($information);
    }
}
