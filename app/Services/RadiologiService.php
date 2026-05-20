<?php

namespace App\Services;

use App\MasterTarif;
use App\RadiologiImage;
use App\Models\StatusTransaksi;
use App\Repositories\LogRadiologiRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        $rekamMedisId = DB::table('log_rekam_medis')
            ->where('referensi_id', $radiologiId)
            ->where('referensi_tabel', 'log_radiologi')
            ->value('id');

        $this->logRadiologiRepository->update(
            $radiologiId,
            json_encode($information),
            $request->dokter_interpretasi,
            isset($request->finalize) ? ($request->finalize == 1 ? StatusTransaksi::DONE : StatusTransaksi::READY ) : StatusTransaksi::READY
        );

        if (isset($request->finalize)) {
            if ($request->finalize=='1') {
                DB::update(
                    "UPDATE riwayat_pasien SET log_status='Done'
                    WHERE log_type='Radiologi' AND log_table='log_rekam_medis' AND log_id={$rekamMedisId};"
                );
            } else {
                DB::update(
                    "UPDATE riwayat_pasien SET log_status='Ready'
                    WHERE log_type='Radiologi' AND log_table='log_rekam_medis' AND log_id={$rekamMedisId};"
                );
            }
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

    public function getDetailTarif($tindakan_id)
    {
        return MasterTarif::where('tindakan_id', '=', $tindakan_id)
            ->with(['masterTindakan', 'jenisTarif'])->first();
    }
}
