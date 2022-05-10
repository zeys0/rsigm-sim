<?php

namespace App\Services;

use App\LogTindakan;
use App\MasterTarif;
use App\LogTindakanKaryawan;
use App\Repositories\LogRadiologiRepository;
use Illuminate\Http\Request;
use App\RadiologiImage;
use App\Models\StatusTransaksi;
use App\RiwayatPasien;
use Image;
use DB;
use Illuminate\Support\Facades\Log;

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
            $request->dokter_interpretasi,
            isset($request->finalize) ? StatusTransaksi::DONE : StatusTransaksi::READY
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

                $gImg->storeAs('radiologi/full/', 'full-'.$filename, 'public_images');
                $dcoImg = new RadiologiImage();
                $dcoImg->image = $filename;
                $dcoImg->log_radiologi_id = $radiologiId;
                $dcoImg->file_type = $gImg->getClientOriginalExtension();
                $dcoImg->file_size = $gImg->getSize();

                $dcoImg->save();
            }
        }
    }

    public function deleteTindakan($tindakan_id, $pendaftaran_id)
    {
        LogTindakan::where('id', $tindakan_id)->delete();
        $totalCostRadiologi = LogTindakan::where('log_pendaftaran_id', $pendaftaran_id)->where('log_type', 'Radiologi')->sum('total_tarif');

        return RiwayatPasien::where('log_pendaftaran_id', $pendaftaran_id)->where('log_type', 'Radiologi')->update(
            [
                'total_cost' => $totalCostRadiologi
            ]
        );

    }

    public function getDetailTarif($tindakan_id)
    {
        return MasterTarif::where('tindakan_id', '=', $tindakan_id)
            ->with(['masterTindakan', 'jenisTarif'])->first();
    }
}
