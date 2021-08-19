<?php

namespace App\Services;

use App\LogTindakan;
use App\MasterTarif;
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

    public function createTindakanRadiologi(Request $request)
    {
        $pendaftaran_id = $request->rad_log_pendaftaran_id;
        $tindakan_id    = $request->tindakan_radiologi_id;
        $pasien_id      = $request->rad_pasien_id;
        $log_id         = $request->rad_log_id;
        $masterTarif    = MasterTarif::where('tindakan_id', '=', $tindakan_id)
                            ->with(['masterTindakan', 'jenisTarif'])->first();

        if ($masterTarif == null) {
            return false;
        }
        
        LogTindakan::create(
            [ 
                'log_pendaftaran_id' => $pendaftaran_id,
                'log_type'          => 'Radiologi',
                'log_table'         => 'log_radiologi',
                'tindakan_id'       => $tindakan_id,
                'log_id'            => $log_id,
                'pasien_id'         => $pasien_id,
                'tarif_jenis_id'    => 5,
                'keterangan'        => '',
                'kode_tindakan'     => $masterTarif->masterTindakan->kode_tindakan, 
                'nama_tindakan'     => $masterTarif->masterTindakan->tindakan, 
                'nama_tarif_jenis'  => $masterTarif->jenisTarif->nama_tarif_jenis,
                'fixed_cost'        => $masterTarif->fixed_cost,
                'variable_cost'     => $masterTarif->variable_cost,
                'total_cost'        => $masterTarif->total_cost,  
                'laba'              => $masterTarif->laba, 
                'harga_jual'        => $masterTarif->harga_jual, 
                'jasa_medis'        => $masterTarif->jasa_medis,  
                'tarif'             => $masterTarif->tarif,
                'tarif_pembulatan'  => $masterTarif->tarif_pembulatan, 
                'user_id'           => Auth()->user()->id
            ]
        );

        $totalCostRadiologi = LogTindakan::where('log_pendaftaran_id', $pendaftaran_id)->where('log_type', 'Radiologi')->sum('tarif_pembulatan');

        return RiwayatPasien::where('log_pendaftaran_id', $pendaftaran_id)->where('log_type', 'Radiologi')->update(
            [
                'total_cost' => $totalCostRadiologi
            ]
        );
    }

    public function deleteTindakan($tindakan_id, $pendaftaran_id)
    {
        LogTindakan::where('id', $tindakan_id)->delete();
        $totalCostRadiologi = LogTindakan::where('log_pendaftaran_id', $pendaftaran_id)->where('log_type', 'Radiologi')->sum('tarif_pembulatan');

        return RiwayatPasien::where('log_pendaftaran_id', $pendaftaran_id)->where('log_type', 'Radiologi')->update(
            [
                'total_cost' => $totalCostRadiologi
            ]
        );

    }

    public function getDetailTarif($tindakan_id)
    {
        return MasterTarif::where('tindakan_id', '=', $tindakan_id)
            ->with('masterTindakan')->first();
    }
}
