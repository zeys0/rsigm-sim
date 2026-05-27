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
        $checkAvailable = LogResep::where('log_type',  '=', $log_type)
            ->where('log_table', '=', $log_table)
            ->where('log_id',    '=', $log_id)
            ->first();

        // Tentukan dokter_id dari berbagai sumber (IGD / Spesialis / Klinik Integrasi)
        if (isset($request->dokter_id)) {
            $dokterId = $request->dokter_id;
        } elseif (isset($request->spesialis_dokterid)) {
            $dokterId = $request->spesialis_dokterid;
        } elseif (isset($request->supervisor_id)) {
            $dokterId = $request->supervisor_id;
        } else {
            throw new \Exception("Dokter harus diisi!");
        }

        if ($checkAvailable == null) {
            $logResep = LogResep::create([
                'log_pendaftaran_id' => $idPendaftaran,
                'log_type'           => $log_type,
                'log_table'          => $log_table,
                'log_id'             => $log_id,
                'user_id'            => Auth::user()->id,
                'dokter_id'          => $dokterId,
            ]);

            LogFarmasi::where('log_pendaftaran_id', $idPendaftaran)
                ->update(['log_resep_id' => $logResep->id]);

            return $logResep;
        }

        return $checkAvailable;
    }

    public function getDataObat($log_resep_id)
    {
        return LogResepDetail::where('log_resep_id', $log_resep_id)->get();
    }

    public function createLogResepDetail($idResep, Request $request)
    {
        $idObat      = $request->id_obat      ?? [];
        $namaObat    = $request->nama_obat    ?? [];
        $merekObat   = $request->merek_obat   ?? [];
        $sediaanObat = $request->sediaan_obat ?? [];
        $jumlahObat  = $request->jumlah_obat  ?? [];

        for ($i = 0; $i < count($idObat); $i++) {
            if (empty($idObat[$i])) continue;

            LogResepDetail::create([
                'log_resep_id'    => $idResep,
                'obat_id'         => $idObat[$i],
                'nama_obat'       => $namaObat[$i]    ?? null,
                'merek'           => $merekObat[$i]   ?? null,
                'sedian_obat'     => $sediaanObat[$i] ?? null,
                'jumlah'          => CustomHelpers::parseNumber($jumlahObat[$i] ?? 0),
                'dosis'           => $request->dosis_obat[$i]          ?? null,
                'aturan_pakai'    => $request->aturan_pakai[$i]        ?? null,
                'keterangan'      => $request->keterangan_resep[$i]    ?? null,
                'cara_pemberian'  => $request->cara_pemberian_obat[$i]  ?? null,
                'waktu_pemberian' => $request->waktu_pemberian_obat[$i] ?? null,
                'harga_jual'      => CustomHelpers::parseNumber($request->harga_obat[$i] ?? 0),
                'satuan_id'       => $request->satuan_id[$i]            ?? null,
                'nama_satuan'     => $request->nama_satuan[$i]          ?? null,
                'etiket'          => $request->etiket[$i]               ?? null,
            ]);
        }
    }

    public function createLogFarmasiDetail($idFarmasi, Request $request)
    {
        $idObat             = $request->id_obat               ?? [];
        $namaObat           = $request->nama_obat             ?? [];
        $merekObat          = $request->merek_obat            ?? [];
        $sediaanObat        = $request->sediaan_obat          ?? [];
        $dosisObat          = $request->dosis_obat            ?? [];
        $jumlahObat         = $request->jumlah_obat           ?? [];
        $caraPemberianObat  = $request->cara_pemberian_obat   ?? [];
        $waktuPemberianObat = $request->waktu_pemberian_obat  ?? [];
        $hargaJualObat      = $request->harga_obat            ?? [];
        $idSatuan           = $request->satuan_id             ?? [];
        $namaSatuan         = $request->nama_satuan           ?? [];
        $eTiket             = $request->etiket                ?? [];
        $keteranganResep    = $request->keterangan_resep      ?? [];
        $aturanPakai        = $request->aturan_pakai          ?? [];  
        $nomorBatch         = $request->nomor_batch           ?? [];
        $expiredDate        = $request->expired_date          ?? [];

        for ($i = 0; $i < count($idObat); $i++) {
            if (empty($idObat[$i])) continue;

            LogFarmasiDetail::create([
                'log_farmasi_id'  => $idFarmasi,
                'obat_id'         => $idObat[$i],
                'nama_obat'       => $namaObat[$i]           ?? null,
                'merek'           => $merekObat[$i]          ?? null,
                'sedian_obat'     => $sediaanObat[$i]        ?? null,
                'dosis'           => $dosisObat[$i]          ?? null,
                'jumlah'          => CustomHelpers::parseNumber($jumlahObat[$i] ?? 0),
                'cara_pemberian'  => $caraPemberianObat[$i]  ?? null,
                'waktu_pemberian' => $waktuPemberianObat[$i] ?? null,
                'satuan_id'       => $idSatuan[$i]           ?? null,
                'nama_satuan'     => $namaSatuan[$i]         ?? null,
                'etiket'          => $eTiket[$i]             ?? null,
                'keterangan'      => $keteranganResep[$i]    ?? null,
                'harga_jual'      => CustomHelpers::parseNumber($hargaJualObat[$i] ?? 0),
                'aturan_pakai'    => $aturanPakai[$i]        ?? null,

                // Kolom FEFO
                'nomor_batch'     => $nomorBatch[$i]         ?? null,
                'expired_date'    => $expiredDate[$i]        ?? null,
            ]);
        }
    }

    public function deleteLogResepDetailByPendaftaranId($idPendaftaran)
    {
        $checkAvailable = LogResep::where('log_pendaftaran_id', '=', $idPendaftaran)->first();
        if ($checkAvailable != null) {
            return LogResepDetail::where('log_resep_id', $checkAvailable->id)->delete();
        }
        return true;
    }

    public function deleteLogFarmasiDetailByPendaftaranId($idPendaftaran)
    {
        $checkAvailable = LogFarmasi::where('log_pendaftaran_id', '=', $idPendaftaran)->first();
        if ($checkAvailable != null) {
            return LogFarmasiDetail::where('log_farmasi_id', $checkAvailable->id)->delete();
        }
        return true;
    }
}