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

    public function createTindakanRadiologi(Request $request, $masterTarif)
    {
        DB::beginTransaction();
        $pendaftaran_id = $request->rad_log_pendaftaran_id;
        $tindakan_id    = $request->tindakan_radiologi_id;
        $pasien_id      = $request->rad_pasien_id;
        $log_id         = $request->rad_log_id;
        $pph = ($masterTarif->jasa_medis * $request->jumlah) / 2 * 0.05;
        try {
            $logTindakan = LogTindakan::create(
                [ 
                    'log_pendaftaran_id' => $pendaftaran_id,
                    'log_type'          => 'Radiologi',
                    'log_table'         => 'log_radiologi',
                    'tindakan_id'       => $tindakan_id,
                    'log_id'            => $log_id,
                    'pasien_id'         => $pasien_id,
                    'tarif_jenis_id'    => 5,
                    'keterangan'        => '',
                    'kode_tindakan'     => $masterTarif->master_tindakan->kode_tindakan, 
                    'nama_tindakan'     => $masterTarif->master_tindakan->tindakan, 
                    'nama_tarif_jenis'  => $masterTarif->jenis_tarif->nama_tarif_jenis,
                    'fixed_cost'        => $masterTarif->fixed_cost,
                    'variable_cost'     => $masterTarif->variable_cost,
                    'total_cost'        => $masterTarif->total_cost,  
                    'laba'              => $masterTarif->laba, 
                    'harga_jual'        => $masterTarif->harga_jual, 
                    'jasa_medis'        => $masterTarif->jasa_medis,  
                    'pph_pr'            => 0.05,
                    'pph_rp'            => $pph,
                    'tarif'             => $masterTarif->tarif,
                    'tarif_pembulatan'  => $masterTarif->tarif_pembulatan, 
                    'jumlah'            => $request->jumlah,
                    'total_tarif'       => $request->biaya_tindakan,
                    'user_id'           => Auth()->user()->id
                ]
            );
            
            LogTindakanKaryawan::create(
                [
                    'log_tindakan_id'   => $logTindakan->id,
                    'karyawan_id'       => $request->dokter_id,
                    'sebagai'           => 'Dokter Umum'
                ]
            );

            $totalCostRadiologi = LogTindakan::where('log_pendaftaran_id', $pendaftaran_id)->where('log_type', 'Radiologi')->sum('total_tarif');
    
            RiwayatPasien::where('log_pendaftaran_id', $pendaftaran_id)->where('log_type', 'Radiologi')->update(
                [
                    'total_cost' => $totalCostRadiologi
                ]
            );

            DB::commit();
            $response = array(
                'status' => true,
                'message' => 'Update data sukses.',
                'note' => '',
            );
        } catch (\Exception $e) {
            DB::rollback();
            // something went wrong
            $response = array(
                'status' => false,
                'message' => 'Update data gagal.',
                'note' => $e->getMessage(),
            );
        }
        
        return $response;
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
