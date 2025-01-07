<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Helpers\CustomHelpers;
use App\LogResep;
use App\LogResepDetail;
use App\LogSpesialis;
use App\LogFarmasi;
use App\LogFarmasiDetail;

class LogResepRepository
{
    public function findOrCreateLogResep($idPendaftaran, $log_type, $log_table, $log_id, Request $request)
    {
        $checkAvailable = LogResep::where('log_type', '=',$log_type)
            ->where('log_table', '=', $log_table)
            ->where('log_id', '=', $log_id)
            ->first();
        // IGD
        if (isset($request->dokter_id)) {
            $dokterId = $request->dokter_id;
        } else {
            // Spesialist
            if (isset($request->spesialis_dokterid)) {
                $dokterId = $request->spesialis_dokterid;
            } else {
                // Klinik Integrasi
                if (isset($request->supervisor_id)) {
                    $dokterId = $request->supervisor_id;
                } else {
                    throw new \Exception("Dokter harus diisi!");
                }
            }
        }

        if ($checkAvailable == null) {
            $logResep = LogResep::create(
                [
                    'log_pendaftaran_id'=> $idPendaftaran,
                    'log_type'          => $log_type,
                    'log_table'         => $log_table,
                    'log_id'            => $log_id,
                    'user_id'           => Auth::user()->id,
                    'dokter_id'         => $dokterId
                ]
            );

            LogFarmasi::where('log_pendaftaran_id', $idPendaftaran)
                ->update(
                    ['log_resep_id' => $logResep->id]
                );
            return $logResep;
        }
        return $checkAvailable;
    }

    public function getDataObat($log_resep_id)
    {
        $getResepObat = LogResepDetail::where('log_resep_id', $log_resep_id)->get();
        return $getResepObat;
    }

    public function createLogResepDetail($idResep, Request $request)
    {
        $idObat             = $request->id_obat;
        $namaObat           = $request->nama_obat;
        $dosisObat          = $request->dosis_obat;
        $jumlahObat         = $request->jumlah_obat;
        $caraPemberianObat  = $request->cara_pemberian_obat;
        $waktuPemberianObat = $request->waktu_pemberian_obat;
        $hargaJualObat      = $request->harga_obat;
        $idSatuan           = $request->satuan_id;
        $namaSatuan         = $request->nama_satuan;
        $eTiket             = $request->etiket;
        $keteranganResep    = $request->keterangan_resep;

        for ($i=0; $i < count($idObat); $i++) {
            if ($idObat[$i]<>null) {
                LogResepDetail::create(
                    [
                        'log_resep_id'      => $idResep,
                        'obat_id'           => $idObat[$i],
                        'dosis'             => $dosisObat[$i],
                        'jumlah'            => CustomHelpers::parseNumber($jumlahObat[$i]),
                        'cara_pemberian'    => $caraPemberianObat[$i],
                        'waktu_pemberian'   => $waktuPemberianObat[$i],
                        'harga_jual'        => CustomHelpers::parseNumber($hargaJualObat[$i]),
                        'nama_obat'         => $namaObat[$i],
                        'satuan_id'         => $idSatuan[$i],
                        'nama_satuan'       => $namaSatuan[$i],
                        'etiket'            => $eTiket[$i],
                        'keterangan'        => $keteranganResep[$i]
                    ]
                );
            }
        }
    }

    public function createLogFarmasiDetail($idFarmasi, Request $request)
    {
        $idObat             = $request->id_obat;
        $namaObat           = $request->nama_obat;
        $dosisObat          = $request->dosis_obat;
        $jumlahObat         = $request->jumlah_obat;
        $caraPemberianObat  = $request->cara_pemberian_obat;
        $waktuPemberianObat = $request->waktu_pemberian_obat;
        $hargaJualObat      = $request->harga_obat;
        $idSatuan           = $request->satuan_id;
        $namaSatuan         = $request->nama_satuan;
        $eTiket             = $request->etiket;
        $keteranganResep    = $request->keterangan_resep;

        for ($i=0; $i < count($idObat); $i++) {
            if ($idObat[$i]<>null) {
                LogFarmasiDetail::create(
                    [
                        'log_farmasi_id'   => $idFarmasi,
                        'obat_id'          => $idObat[$i],
                        'dosis'            => $dosisObat[$i],
                        'jumlah'           => CustomHelpers::parseNumber($jumlahObat[$i]),
                        'cara_pemberian'   => $caraPemberianObat[$i],
                        'waktu_pemberian'  => $waktuPemberianObat[$i],
                        'satuan_id'         => $idSatuan[$i],
                        'nama_satuan'       => $namaSatuan[$i],
                        'etiket'            => $eTiket[$i],
                        'keterangan'        => $keteranganResep[$i],
                        'harga_jual'       => CustomHelpers::parseNumber($hargaJualObat[$i]),
                        'nama_obat'        => $namaObat[$i]
                    ]
                );
            }
        }
    }

    public function deleteLogResepDetailByPendaftaranId($idPendaftaran)
    {
        $checkAvailable = LogResep::where('log_pendaftaran_id', '=',$idPendaftaran)->first();
        if ($checkAvailable != null) {
            return LogResepDetail::where('log_resep_id', $checkAvailable->id)->delete();
        }
        return true;
    }

    public function deleteLogFarmasiDetailByPendaftaranId($idPendaftaran)
    {
        $checkAvailable = LogFarmasi::where('log_pendaftaran_id', '=',$idPendaftaran)->first();
        if ($checkAvailable != null) {
            return LogFarmasiDetail::where('log_farmasi_id', $checkAvailable->id)->delete();
        }
        return true;
    }
}

