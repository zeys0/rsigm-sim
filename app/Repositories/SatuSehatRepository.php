<?php

namespace App\Repositories;

use App\SatuSehat;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SatuSehatRepository
{
    public function createLogSatuSehat(
        $uuid,
        $namaNakes,
        $ktpNakes,
        $namaPasien,
        $ktpPasien,
        $waktuDatang,
        $idLokasi,
        $namaLokasi,
        $tanggalKunjungan
    )
    {
        return SatuSehat::create(
            [
                'uuid' => $uuid,
                'nama_pasien' => $namaPasien,
                'ktp_pasien' => $ktpPasien,
                'nama_nakes' => $namaNakes,
                'ktp_nakes' => $ktpNakes,
                'waktu_datang' => $waktuDatang,
                'id_lokasi' => $idLokasi,
                'nama_lokasi' => $namaLokasi,
                'tanggal_kunjungan' => $tanggalKunjungan
            ]
        );
    }

    public function updateSelesaiPelayanan($uuid, $idNakes, $idPasien, $waktuPulang) {
        return SatuSehat::where('uuid', $uuid)->update(
            [
                'id_satusehat_pasien' => $idPasien,
                'id_satusehat_nakes' => $idNakes,
                'waktu_pulang' => $waktuPulang
            ]
        );
    }

    public function updateWaktuMulai($uuid, $waktuMulai) {
        return SatuSehat::where('uuid', $uuid)->update(['waktu_proses_mulai' => $waktuMulai]);
    }

    public function updateWaktuSelesai($uuid, $waktuSelesai) {
        return SatuSehat::where('uuid', $uuid)->update(['waktu_proses_selesai' => $waktuSelesai]);
    }
}

