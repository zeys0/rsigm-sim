<?php

namespace App\Repositories;

use App\Kamar;
use App\LogRekamMedis;
use App\LogTindakan;
use App\LogTindakanKaryawan;
use App\RiwayatPasien;
use App\Models\LogType;
use App\Models\StatusTransaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Debugbar;

class RawatInapRepository implements LogRepository
{
    public function get(int $rawatInapId)
    {
        return LogRekamMedis::where('id', '=', $rawatInapId)
            ->where('tipe', LogType::RAWAT_INAP)
            ->first();
    }

    public function getInRange($startDate, $endDate)
    {
        return LogRekamMedis::where('tipe', LogType::RAWAT_INAP)
            ->where(
                DB::raw('LEFT(`log_rekam_medis`.`tanggal_mulai`, 10)'),
                '>=',
                date('Y-m-d', strtotime($startDate))
            )
            ->where(
                DB::raw('LEFT(`log_rekam_medis`.`tanggal_mulai`, 10)'),
                '<=',
                date('Y-m-d', strtotime($endDate))
            )
            ->with('pasien')
            ->with('dokter')
            ->with('kamar.kamar_type')
            ->with('pendaftaran:id,nomor_pendaftaran');
    }

    public function getInRangeWithStatusFilter($startDate, $endDate, $status_finalisasi, $pasienId)
    {
        if ($status_finalisasi == 'All') {
            return LogRekamMedis::where('tipe', LogType::RAWAT_INAP)
                ->where(DB::raw('LEFT(log_rekam_medis.tanggal_mulai,10)'), '>=', date('Y-m-d', strtotime($startDate)))
                ->where(DB::raw('LEFT(log_rekam_medis.tanggal_mulai,10)'), '<=', date('Y-m-d', strtotime($endDate)))
                ->where(DB::raw('CONVERT(log_rekam_medis.pasien_id, CHAR(10))'), 'like', '%' . $pasienId . '%')
                ->with('pasien:id,nomor_rm,nama,kelamin')
                ->with('pendaftaran:id,nomor_pendaftaran')
                ->with('dokter:id,name')
                ->orderby('log_rekam_medis.id', 'desc');
        }
    }

    public function create(int $pendaftaranId, int $userId, int $pasienId, ?array $detail)
    {
        return LogRekamMedis::create(
            array_merge(
                [
                    'log_pendaftaran_id'    => $pendaftaranId,
                    'tipe'                  => LogType::RAWAT_INAP,
                    'tanggal_mulai'         => date('Y-m-d H:i:s'),
                    'user_id'               => $userId,
                    'pasien_id'             => $pasienId,
                    'information'           => json_encode(array()),
                    'status'                => StatusTransaksi::READY,
                ],
                $detail
            )
        );
    }

    public function update(int $logRawatInapId, ?string $information, ?int $dokterId)
    {
        LogRekamMedis::where('id', '=', $logRawatInapId)
            ->where('tipe', LogType::RAWAT_INAP)
            ->update(
                [
                    'information' => $information,
                    'dokter_id' => $dokterId,
                ]
            );
    }

    public function getByPendaftaran($id)
    {
        return LogRekamMedis::where('log_pendaftaran_id', $id)
            ->where('tipe', LogType::RAWAT_INAP)
            ->first();
    }

    public function updateKetersediaanKamar()
    {
        DB::update("UPDATE kamar SET status_kamar='Ready';");
        DB::update(
            "UPDATE kamar SET status_kamar='Not Ready'
            WHERE id IN
                (
                    SELECT kamar_id FROM log_rekam_medis
                    WHERE tipe='Rawat Inap' AND status='Ready' AND deleted_at IS NULL
                );"
        );
    }

    public function getActiveKamarWithPasien()
    {
        $booked = [];
        $data = DB::select(
            "SELECT kamar.id, lrm.log_pendaftaran_id, lrm.pasien_id, pasien.nama
            FROM kamar
            JOIN log_rekam_medis lrm ON lrm.kamar_id = kamar.id
            JOIN pasien ON pasien.id = lrm.pasien_id
            WHERE lrm.tipe = 'Rawat Inap' AND lrm.status = 'Ready'
            AND kamar.deleted_at IS NULL AND lrm.deleted_at IS NULL"
        );

        foreach ($data as $room) {
            $booked[$room->id] = $room->nama;
        }

        return $booked;
    }
}
