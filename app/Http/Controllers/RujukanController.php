<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Rujukan;
use Auth;
use DB;
use App\logIgd;
use App\LogOralScreening;
use App\RiwayatPasien;

class RujukanController extends Controller
{
    
    public function createRujukan(Request $request)
    {
        $this->validate(
            $request,
            [
                'log_pendaftaran_id'        => 'required',
                'pasien_id'                 => 'required',
                'riwayat_pasien_asal_id'    => 'required',
                'dokter_asal_id'            => 'required',
                'description'               => 'required',
                'master_unit'               => 'required'
            ]
        );

        DB::beginTransaction();
        try {
            switch ($request->master_unit) {
                case 'IGD':
                    $logId  = LogIgd::create(
                        [
                            'log_pendaftaran_id'    => $request->log_pendaftaran_id,
                            'datetime'              => date('Y-m-d H:i:s'),
                            'user_id'               => Auth::user()->id,
                            'pasien_id'             => $request->pasien_id,
                            'information'           => json_encode(array()),
                            'status_igd'            => 'Ready'
                        ]
                    )->id;
                    $riwayatId  = RiwayatPasien::create(
                        [
                            'log_pendaftaran_id'    => $request->log_pendaftaran_id,
                            'pasien_id'             => $request->pasien_id,
                            'nomor_rm'              => '',
                            'log_type'              => 'IGD',
                            'log_table'             => 'log_igd',
                            'log_id'                => $logId,
                            'nomor_referensi'       => '',
                            'datetime'              => date('Y-m-d H:i:s')
                        ]
                    )->id;
                    break;
                case 'Oral Screening':
                    $information = [
                        'ortodogram_awal'           => '',
                        'keterangan_diagnosa'       => '',
                        'keterangan_rujukan'        => ''
                    ];
        
                    $logId = LogOralScreening::create(
                        [
                            'log_pendaftaran_id'    => $request->log_pendaftaran_id,
                            'datetime'              => date('Y-m-d H:i:s'),
                            'user_id'               => Auth::user()->id,
                            'pasien_id'             => $request->pasien_id,
                            'evaluasi_hasil'        => json_encode($information),
                            'status'                => 'Ready',
                        ]
                    )->id;

                    $riwayatId  = RiwayatPasien::create(
                        [
                            'log_pendaftaran_id'    => (int)$request->log_pendaftaran_id,
                            'pasien_id'             => (int)$request->pasien_id,
                            'nomor_rm'              => '',
                            'log_type'              => 'Oral Screening',
                            'log_table'             => 'log_oral_screening',
                            'log_id'                => $logId,
                            'nomor_referensi'       => '',
                            'datetime'              => date('Y-m-d H:i:s')
                        ]
                    )->id;
                    break;
                case 'Radiologi':
                    # code...
                    break;
                default:
                    # code...
                    break;
            }

            if (isset($riwayatId)) {
                Rujukan::create(
                    [
                        'riwayat_pasien_asal_id'    => $request->riwayat_pasien_asal_id,
                        'riwayat_pasien_rujukan_id' => $riwayatId,
                        'dokter_id'                 => $request->dokter_id,
                        'created_by'                => Auth::user()->id,
                        'description'               => $request->description
                    ]
                );
            }

            DB::commit();
            $response   = array(
                'status'        => true,
                'message'       => 'Simpan Transaksi Sukses',
                'id'            => '',
                'note'          => ''
            );
        } catch (\Exception $exception) {
            DB::rollback();
            $response = array(
                'status'        => false,
                'message'       => 'Simpan data gagal.',
                'id'            => '',
                'note'          => $exception->getMessage(),
            );
        }

        return response()->json($response);
    }
}
