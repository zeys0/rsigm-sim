<?php

namespace App\Repositories;

use App\Kamar;
use App\LogRawatInap;
use App\LogTindakan;
use App\LogTindakanKaryawan;
use App\RiwayatPasien;
use Illuminate\Support\Facades\Auth;
use App\Models\StatusTransaksi;
use Debugbar;
use Illuminate\Support\Facades\DB;

class RawatInapRepository implements LogRepository
{
    /**
     * Ambil data log Rawat Inap
     *
     * @param int $rawatInapId
     *
     * @return mixed
     */
    public function get(int $rawatInapId)
    {
        return LogRawatInap::where('id', '=', $rawatInapId)->first();
    }

    /**
     * Mengambil data log radiologi diantara 2 tanggal.
     *
     * @param string $startDate
     * @param string $endDate
     *
     * @return mixed
     */
    public function getInRange($startDate, $endDate)
    {

        return LogRawatInap::where(
            DB::raw('LEFT(`log_rawat_inap`.`datetime`, 10)'),
            '>=',
            date(
                'Y-m-d',
                strtotime($startDate)
            )
        )
            ->where(
                DB::raw('LEFT(`log_rawat_inap`.`datetime`, 10)'),
                '<=',
                date(
                    'Y-m-d',
                    strtotime($endDate)
                )
            )
            ->with('pasien')
            ->with('dokter')
            ->with('kamar.kamar_type')
            ->with('pendaftaran:id,nomor_pendaftaran');
    }

    public function getInRangeWithStatusFilter($startDate, $endDate, $status_finalisasi, $pasienId)
    {
        if ($status_finalisasi == 'All') {
            return LogRawatInap::where(DB::raw('LEFT(log_rawat_inap.datetime,10)'), '>=', date('Y-m-d', strtotime($startDate)))
                ->where(DB::raw('LEFT(log_rawat_inap.datetime,10)'), '<=', date('Y-m-d', strtotime($endDate)))
                ->where(DB::raw('CONVERT(log_rawat_inap.pasien_id, CHAR(10))'), 'like', '%' . $pasienId . '%')
                ->with('pasien:id,nomor_rm,nama,kelamin')
                ->with('pendaftaran:id,nomor_pendaftaran')
                ->with('dokter:id,name')
                ->orderby('log_rawat_inap.id', 'desc');
        }
    }

    public function create(int $pendaftaranId, int $userId, int $pasienId, ?array $detail)
    {
        return LogRawatInap::create(
            array_merge(
                [
                'log_pendaftaran_id'    => $pendaftaranId,
                'datetime'              => date('Y-m-d H:i:s'),
                'user_id'               => $userId,
                'pasien_id'             => $pasienId,
                'information'           => json_encode(array()),
                'status'                => StatusTransaksi::READY,
                ],
                $detail
            )
        );
    }

    /**
     * Update data log Radiologi.
     *
     * @param int         $logRadiologiId
     * @param string|null $information
     * @param int|null    $dokterId
     *
     * @return none
     */
    public function update(int $logRadiologiId, ?string $information, ?int $dokterId)
    {
        LogRawatInap::where('id', '=', $logRadiologiId)
            ->update(
                [
                    'information' => $information,
                    'dokter_id' => $dokterId,
                ]
            );
    }

    public function getByPendaftaran($id)
    {
        return LogRawatInap::where('log_pendaftaran_id', $id)->first();
    }

    public function updateKetersediaanKamar()
    {
        DB::update("UPDATE kamar SET status_kamar='Ready';");
        DB::update(
            "UPDATE kamar SET status_kamar='Not Ready'
            WHERE id IN
                (
                    SELECT kamar_id FROM log_rawat_inap WHERE status='Ready'
                );"
        );
    }

    public function getActiveKamarWithPasien()
    {
        $booked = [];
        $data = DB::select(
            "SELECT kamar.id, lri.log_pendaftaran_id, lri.pasien_id, pasien.nama
            FROM kamar
            JOIN log_rawat_inap lri ON lri.kamar_id = kamar.id
            JOIN pasien ON pasien.id = lri.pasien_id
            WHERE lri.status = 'Ready' AND kamar.deleted_at IS NULL AND lri.deleted_at IS NULL"
        );

        foreach ($data as $room) {
            $booked[$room->id] = $room->nama;
        }

        return $booked;
    }

}
