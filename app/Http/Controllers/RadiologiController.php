<?php

namespace App\Http\Controllers;

use App\Http\Responses\RadiologiFormResponse;
use App\LogRadiologi;
use App\Radiologi_Image;
use App\Repositories\LogRadiologiRepository;
use App\Services\DatatableService;
use Illuminate\Http\Request;
use DB;
use Image;

class RadiologiController extends Controller
{
    public function index()
    {
        return view('pages.radiologi.transaction_radiologi');
    }

    public function list(Request $request, DatatableService $datatableService)
    {
        $data = LogRadiologi::where(
            DB::raw('LEFT(`log_radiologi`.`datetime`, 10)'),
            '>=',
            date(
                'Y-m-d',
                strtotime($request->tanggal_awal)
            )
        )
        ->where(
            DB::raw('LEFT(`log_radiologi`.`datetime`, 10)'),
            '<=',
            date(
                'Y-m-d',
                strtotime($request->tanggal_akhir)
            )
        )
        ->with('pasien')
        ->with('pendaftaran:id,nomor_pendaftaran');

        return $datatableService->logTransaction($data, function ($datum) {
            return url('/pendaftaran/'.$datum->log_pendaftaran_id);
        });
    }

    public function show($id, LogRadiologiRepository $logRadiologiRepository)
    {
        $radiologi = $logRadiologiRepository->get($id);

        return new RadiologiFormResponse($radiologi);
    }

    /**
     * Update Baru Upload Gambar.
     *
     * @param \Illuminate\Http\Request $request
     * @param int                      $id
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $response = $request->all();
        $id_radiologi = $request->radiologi_id;

        //Upload Image Multiple
        if ($request->hasFile('radiologi_image')) {
            $gImgs = $request->radiologi_image;

            foreach ($gImgs as $gImg) {
                $filename = $id_radiologi.'_'.time().'.'.$gImg->getClientOriginalExtension();

                Image::make($gImg)->resize(1280, 720)->save('images/radiologi/big/big-'.$filename);
                Image::make($gImg)->fit(320, 240)->save('images/radiologi/small/small-'.$filename);
                Image::make($gImg)->save('images/radiologi/full/full-'.$filename);

                $dcoImg = new Radiologi_Image();
                $dcoImg->image = $filename;
                $dcoImg->log_radiologi_id = $id_radiologi;

                $dcoImg->save();
            }
        }

        return redirect()->back()->with('info', 'Sukses Save Your Image file.');
    }
}
