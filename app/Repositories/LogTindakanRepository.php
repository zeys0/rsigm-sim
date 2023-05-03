<?php

namespace App\Repositories;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\LogTindakan;
use App\LogTindakanDental;
use App\LogTindakanKaryawan;
use App\RiwayatPasien;

class LogTindakanRepository
{
    // public function insertTindakan($dataTindakan ,$masterTarif, $tarif_jenis_id)
    // {
    //     try {
    //         DB::beginTransaction();
    //         $LogTindakanId  = LogTindakan::create(
    //             [
    //                 'log_pendaftaran_id'=> $dataTindakan['log_pendaftaran_id'],
    //                 'log_type'          => 'Radiologi',
    //                 'log_table'         => 'log_radiologi',
    //                 'tindakan_id'       => $dataTindakan['tindakan_id'],
    //                 'log_id'            => $dataTindakan['log_id'],
    //                 'pasien_id'         => $dataTindakan['pasien_id'],
    //                 'tarif_jenis_id'    => $tarif_jenis_id,
    //                 'keterangan'        => $dataTindakan['keterangan_tindakan'],
    //                 'kode_tindakan'     => $masterTarif->kode_tindakan,
    //                 'nama_tindakan'     => $masterTarif->tindakan,
    //                 'nama_tarif_jenis'  => $masterTarif->nama_tarif_jenis,
    //                 'fixed_cost'        => $masterTarif->fixed_cost,
    //                 'variable_cost'     => $masterTarif->variable_cost ,
    //                 'total_cost'        => $masterTarif->total_cost,
    //                 'laba'              => $masterTarif->laba,
    //                 'harga_jual'        => $masterTarif->harga_jual,
    //                 'jasa_medis'        => $masterTarif->jasa_medis,
    //                 'tarif'             => $masterTarif->tarif,
    //                 'tarif_pembulatan'  => $masterTarif->tarif_pembulatan,
    //                 'user_id'           => Auth::user()->id
    //             ]
    //         );

    //         if ($LogTindakanId) {
    //             $response = array(
    //                 'status' => true,
    //                 'message' => 'insert data sukses.',
    //                 'note' => '',
    //             );
    //         } else {
    //             $response = array(
    //                 'status' => false,
    //                 'message' => 'insert data gagal.',
    //                 'note' => ''
    //             );
    //         }
    //     } catch (\Exception $e) {
    //         DB::rollback();

    //         // something went wrong
    //         $response = array(
    //             'status' => false,
    //             'message' => 'insert data gagal.',
    //             'note' => $e->getMessage(),
    //         );
    //     }

    //     return $response;
    // }

    public function simpanTindakan($request, $log_type, $log_table, $log_id)
    {
        DB::beginTransaction();
        $infoTindakan = json_decode($request->informasi_biaya_tindakan);
        $pph = ($infoTindakan->jasa_medis) / 2 * 0.05;
        try {
            $LogTindakanId = LogTindakan::create(
                [
                    'log_type'          => $log_type,
                    'log_table'         => $log_table,
                    'log_pendaftaran_id'=> $request->log_pendaftaran_id,
                    'log_id'            => $log_id,
                    'pasien_id'         => $request->pasien_id,
                    'tindakan_id'       => $request->tindakan_id,
                    'tarif_jenis_id'    => $infoTindakan->tarif_jenis_id,
                    'keterangan'        => $request->keterangan_tindakan,
                    'kode_tindakan'     => $infoTindakan->master_tindakan->kode_tindakan,
                    'nama_tindakan'     => $infoTindakan->master_tindakan->tindakan,
                    'nama_tarif_jenis'  => $infoTindakan->jenis_tarif->nama_tarif_jenis,
                    'fixed_cost'        => $infoTindakan->fixed_cost,
                    'variable_cost'     => $infoTindakan->variable_cost ,
                    'total_cost'        => $infoTindakan->total_cost,
                    'laba'              => $infoTindakan->laba,
                    'harga_jual'        => $infoTindakan->harga_jual,
                    'jasa_medis'        => $infoTindakan->jasa_medis,
                    'pph_pr'            => 0.05,
                    'pph_rp'            => $pph,
                    'tarif'             => $infoTindakan->tarif,
                    'tarif_pembulatan'  => $infoTindakan->tarif_pembulatan,
                    'jumlah'            => $request->jumlah,
                    'total_tarif'       => $request->biaya_tindakan,
                    'user_id'           => Auth::user()->id
                ]
            )->id;

            // simpan data total cost
            $total_cost = LogTindakan::where('log_type', '=', $log_type)->where('log_id', '=', $log_id)->sum('total_tarif');
            RiwayatPasien::where('log_pendaftaran_id', '=', $request->log_pendaftaran_id)
                ->where('log_type', '=', $log_type)
                ->where('log_id', '=',  $log_id)
                ->update(
                    [
                        'total_cost' => $total_cost
                    ]
                );

            if (isset($request->tenaga_medis_id) && isset($request->sebagai)) { //validasi rekam medis lab dental
                if (!empty($request->tenaga_medis_id)) {
                    if($request->isAnastesi == 1) {
                        for ($i=0; $i < count($request->tenaga_medis_id); $i++) {
                            switch ($request->sebagai[$i]) {
                                case 'Dokter Anastesi':
                                    $jasmed = $infoTindakan->jasmed_dokter_anastesi;
                                    break;
                                case 'Perawat Anastesi':
                                    $jasmed = $infoTindakan->jasmed_perawat_anastesi;
                                    break;

                                default:
                                    $jasmed = $infoTindakan->jasmed_dokter_bedah;
                                    break;
                            }
                            $pph = ($jasmed) / 2 * 0.05;
                            LogTindakanKaryawan::create(
                                [
                                    'log_tindakan_id'   => $LogTindakanId,
                                    'karyawan_id'       => $request->tenaga_medis_id[$i],
                                    'sebagai'           => $request->sebagai[$i],
                                    'total_jasa_medis'  => $jasmed,
                                    'pph_rp'            => $pph
                                ]
                            );
                        }
                    } else {
                        for ($i=0; $i < count($request->tenaga_medis_id); $i++) {
                            $pph = ($infoTindakan->jasa_medis) / 2 * 0.05;
                            LogTindakanKaryawan::create(
                                [
                                    'log_tindakan_id'   => $LogTindakanId,
                                    'karyawan_id'       => $request->tenaga_medis_id[$i],
                                    'sebagai'           => $request->sebagai[$i],
                                    'total_jasa_medis'  => strpos($request->sebagai[$i], "Dokter") !== false ? $infoTindakan->jasa_medis : 0,
                                    'pph_rp'            => strpos($request->sebagai[$i], "Dokter") !== false ? $pph : 0
                                ]
                            );
                        }
                    }
                }
            } elseif ($log_type == 'Radiologi') {
                $pph = ($infoTindakan->jasa_medis) / 2 * 0.05;
                LogTindakanKaryawan::create(
                    [
                        'log_tindakan_id'   => $LogTindakanId,
                        'karyawan_id'       => !empty($request->dokter_id) ? $request->dokter_id : null,
                        'sebagai'           => 'Dokter Umum',
                        'total_jasa_medis'  => $infoTindakan->jasa_medis,
                        'pph_rp'            => $pph
                    ]
                );
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollback();
            return false;
        }
    }

    public function simpanTindakanDental($request, $log_type, $log_table, $log_id)
    {
        DB::beginTransaction();
        $biaya_tindakan = 0;
        $jumlah_tindakan = 0;
        $tindakan_id = 0;
        $fixed_cost = 0;
        $variable_cost = 0;
        $total_cost_all = 0;
        $laba = 0;
        $harga_jual = 0;
        $jasa_medis = 0;
        $tarif = 0;
        $tarif_pembulatan = 0;
        $pph = 0;

        foreach ($request->informasi_biaya_tindakan as $info) {
            $infoTindakan = json_decode($info, true);
            $fixed_cost += $infoTindakan['fixed_cost'];
            $variable_cost += $infoTindakan['variable_cost'];
            $total_cost_all += $infoTindakan['total_cost'];
            $laba += $infoTindakan['laba'];
            $harga_jual += $infoTindakan['harga_jual'];
            $jasa_medis += $infoTindakan['jasa_medis'];
            $tarif += $infoTindakan['tarif'];
            $tarif_pembulatan += $infoTindakan['tarif_pembulatan'];
            $pph += ($infoTindakan['jasa_medis']) / 2 * 0.05;
        }

        foreach ($request->tindakan_id as $tindakan) {
            $tindakan_id += $tindakan;
        }

        foreach ($request->biaya_tindakan as $biaya) {
            $biaya_tindakan += $biaya;
        }

        foreach ($request->jumlah as $jml_tindakan) {
            $jumlah_tindakan += $jml_tindakan;
        }

        try {
            $LogTindakanId = LogTindakan::create(
                [
                    'log_type'          => $log_type,
                    'log_table'         => $log_table,
                    'log_pendaftaran_id'=> $request->log_pendaftaran_id,
                    'log_id'            => $log_id,
                    'pasien_id'         => $request->pasien_id,
                    'keterangan'        => $request->keterangan_tindakan,
                    'nama_tindakan'     => $request->nama_tindakan,
                    'fixed_cost'        => $fixed_cost,
                    'variable_cost'     => $variable_cost,
                    'total_cost'        => $total_cost_all,
                    'laba'              => $laba,
                    'harga_jual'        => $harga_jual,
                    'jasa_medis'        => $jasa_medis,
                    'pph_pr'            => 0.05,
                    'pph_rp'            => $pph,
                    'tarif'             => $tarif,
                    'tarif_pembulatan'  => $tarif_pembulatan,
                    'jumlah'            => $jumlah_tindakan,
                    'total_tarif'       => $biaya_tindakan,
                    'user_id'           => Auth::user()->id
                ]
            )->id;

            foreach ($request->tindakan_id as $key => $tindakan) {
                $infoTindakan = json_decode($request->informasi_biaya_tindakan[$key], true);
                $pph = ($infoTindakan['jasa_medis']) / 2 * 0.05;

                $LogTindakanDental = LogTindakanDental::create(
                    [
                        'log_tindakan_id'   => $LogTindakanId,
                        'tindakan_id'       => $tindakan,
                        'nama_tindakan'     => $infoTindakan['master_tindakan']['tindakan'],
                        'tarif_jenis_id'    => $infoTindakan['tarif_jenis_id'],
                        'nama_tarif_jenis'  => $infoTindakan['jenis_tarif']['nama_tarif_jenis'],
                        'kode_tindakan'     => $infoTindakan['master_tindakan']['kode_tindakan'],
                        'fixed_cost'        => $infoTindakan['fixed_cost'],
                        'variable_cost'     => $infoTindakan['variable_cost'],
                        'total_cost'        => $infoTindakan['total_cost'],
                        'laba'              => $infoTindakan['laba'],
                        'harga_jual'        => $infoTindakan['harga_jual'],
                        'jasa_medis'        => $infoTindakan['jasa_medis'],
                        'pph_pr'            => 0.05,
                        'pph_rp'            => $pph,
                        'jumlah'            => $request->jumlah[$key],
                        'tarif'             => $request->biaya_tindakan[$key],
                        'tarif_pembulatan'  => $request->biaya_tindakan[$key],
                        'total_tarif'       => $request->biaya_tindakan[$key]
                    ]
                );
            }

            // simpan data total cost
            $total_cost = LogTindakan::where('log_type', '=', $log_type)->where('log_id', '=', $log_id)->sum('total_tarif');
            RiwayatPasien::where('log_pendaftaran_id', '=', $request->log_pendaftaran_id)
                ->where('log_type', '=', $log_type)
                ->where('log_id', '=',  $log_id)
                ->update(
                    [
                        'total_cost' => $total_cost
                    ]
                );

            if (isset($request->tenaga_medis_id) && isset($request->sebagai)) { //validasi rekam medis lab dental
                if (!empty($request->tenaga_medis_id)) {
                    for ($i=0; $i < count($request->tenaga_medis_id); $i++) {
                        LogTindakanKaryawan::create(
                            [
                                'log_tindakan_id'   => $LogTindakanId,
                                'karyawan_id'       => $request->tenaga_medis_id[$i],
                                'sebagai'           => $request->sebagai[$i]
                            ]
                        );
                    }
                }
            } elseif ($log_type == 'Radiologi') {
                LogTindakanKaryawan::create(
                    [
                        'log_tindakan_id'   => $LogTindakanId,
                        'karyawan_id'       => !empty($request->dokter_id) ? $request->dokter_id : null,
                        'sebagai'           => 'Dokter Umum'
                    ]
                );
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollback();
            return false;
        }
    }

    public function deleteLogTindakan($id, $log_pendaftaran_id)
    {
        DB::beginTransaction();
        try {
            LogTindakan::where('id', $id)->delete();
            LogTindakanDental::where('log_tindakan_id', $id)->delete();
            LogTindakanKaryawan::where('log_tindakan_id', $id)->delete();
            $logType = LogTindakan::where('id', $id)->withTrashed()->first()->log_type;
            $totalCost = LogTindakan::where('log_pendaftaran_id', $log_pendaftaran_id)->where('log_type', $logType)->sum('total_tarif');

            RiwayatPasien::where('log_pendaftaran_id', $log_pendaftaran_id)->where('log_type', $logType)->update(
                [
                    'total_cost' => $totalCost
                ]
            );
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollback();
            return false;
        }
    }
}
