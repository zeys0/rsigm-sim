<?php

namespace App\Services;

use App\Repositories\LogRadiologiRepository;
use Illuminate\Http\Request;
use App\RadiologiImage;
use App\Models\StatusTransaksi;
use Image;
use DB;

class RadiologiService
{
    protected $logRadiologiRepository;

    public function __construct(LogRadiologiRepository $logRadiologiRepository)
    {
        $this->logRadiologiRepository = $logRadiologiRepository;
    }

    /**
     * Update data log Radiologi.
     *
     * @param \Illuminate\Http\Request $request
     */
    public function update(Request $request)
    {
        $radiologiId = $request->radiologi_id;
        $information = array_filter($request->all());

        unset($information['_token']);
        unset($information['_method']);
        unset($information['radiologi_image']);

        $this->logRadiologiRepository->update(
            $radiologiId,
            json_encode($information),
            $request->dokter_id,
            isset($request->finalize) ? StatusTransaksi::DONE : StatusTransaksi::READY,
        );

        if (isset($request->finalize)) {
            DB::update(
                "UPDATE riwayat_pasien SET log_status='Done' 
                WHERE log_type='Radiologi' AND log_table='log_radiologi' AND log_id=$radiologiId;"
            );
        }

        //Upload Image Multiple
        if ($request->hasFile('radiologi_image')) {
            $gImgs = $request->radiologi_image;

            foreach ($gImgs as $gImg) {
                $filename = $radiologiId . '_' . time() . '.' . $gImg->getClientOriginalExtension();

                Image::make($gImg)->resize(1280, 720)->save('images/radiologi/big/big-' . $filename);
                Image::make($gImg)->fit(320, 240)->save('images/radiologi/small/small-' . $filename);
                Image::make($gImg)->save('images/radiologi/full/full-' . $filename);

                $dcoImg = new RadiologiImage();
                $dcoImg->image = $filename;
                $dcoImg->log_radiologi_id = $radiologiId;

                $dcoImg->save();
            }
        }
    }
}
