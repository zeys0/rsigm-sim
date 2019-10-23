<?php

namespace App\Http\Controllers;

use App\Http\Responses\SpesialisFormResponse;
use App\LogSpesialis;
use App\SpesialisImage;
use App\Repositories\LogSpesialisRepository;
use App\Repositories\RiwayatPasienRepository;
use App\Services\DatatableService;
use Illuminate\Http\Request;
use DB;
use Image;

class SpesialisController extends Controller
{
    public function index()
    {
        return view('pages.spesialis.spesialis_list');
    }

    public function list(Request $request, DatatableService $datatableService, LogSpesialisRepository $logSpesialisRepository)
    {
        $data = $logSpesialisRepository->getInRange($request->tanggal_awal, $request->tanggal_akhir);
        return $datatableService->logTransaction($data, function ($datum) {
            return url('/pendaftaran/'.$datum->log_pendaftaran_id);
        });
    }

    public function show($id, LogSpesialisRepository $logSpesialisRepository, RiwayatPasienRepository $riwayatPasienRepository)
    {
        $spesialis = $logSpesialisRepository->get($id);

        return new SpesialisFormResponse(
            $spesialis,
            $riwayatPasienRepository->get('Spesialis', $id),
        );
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
        $id_spesialis = $request->spesialis_id;

        //Upload Image Multiple
        if ($request->hasFile('spesialis_image')) {
            $gImgs = $request->spesialis_image;

            foreach ($gImgs as $gImg) {
                $filename = $id_spesialis.'_'.time().'.'.$gImg->getClientOriginalExtension();

                Image::make($gImg)->resize(1280, 720)->save('images/spesialis/big/big-'.$filename);
                Image::make($gImg)->fit(320, 240)->save('images/spesialis/small/small-'.$filename);
                Image::make($gImg)->save('images/spesialis/full/full-'.$filename);

                $dcoImg = new SpesialisImage();
                $dcoImg->image = $filename;
                $dcoImg->log_spesialis_id = $id_spesialis;

                $dcoImg->save();
            }
        }

        return redirect()->back()->with('info', 'Sukses Save Your Image file.');
    }
}
