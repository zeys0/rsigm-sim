<?php

namespace App\Repositories;

use App\Models\LogType;
use App\Models\StatusTransaksi;
use Illuminate\Support\Facades\DB;

class RawatInapRepository implements LogRepository
{
    private $logRekamMedisRepository;

    public function __construct(LogRekamMedisRepository $logRekamMedisRepository)
    {
        $this->logRekamMedisRepository = $logRekamMedisRepository;
    }

    public function get(int $rawatInapId)
    {
        return $this->logRekamMedisRepository->get($rawatInapId, LogType::RAWAT_INAP);
    }

    public function getInRange($startDate, $endDate)
    {
        return $this->logRekamMedisRepository->getInRange(
            $startDate,
            $endDate,
            LogType::RAWAT_INAP,
            ['pasien', 'dokter', 'kamar.kamar_type', 'pendaftaran:id,nomor_pendaftaran']
        );
    }

    public function getInRangeWithStatusFilter($startDate, $endDate, $status_finalisasi, $pasienId)
    {
        if ($status_finalisasi == 'All') {
            return $this->logRekamMedisRepository->getInRange(
                    $startDate,
                    $endDate,
                    LogType::RAWAT_INAP,
                    ['pasien:id,nomor_rm,nama,kelamin', 'pendaftaran:id,nomor_pendaftaran', 'dokter:id,name']
                )
                ->where(DB::raw('CONVERT(log_rekam_medis.pasien_id, CHAR(10))'), 'like', '%' . $pasienId . '%')
                ->orderby('log_rekam_medis.id', 'desc');
        }
    }

    public function create(int $pendaftaranId, int $userId, int $pasienId, ?array $detail)
    {
        return $this->logRekamMedisRepository->create(array_merge(
            [
                'log_pendaftaran_id' => $pendaftaranId,
                'tipe'               => LogType::RAWAT_INAP,
                'tanggal_mulai'      => date('Y-m-d H:i:s'),
                'user_id'            => $userId,
                'pasien_id'          => $pasienId,
                'information'        => json_encode([]),
                'status'             => StatusTransaksi::READY,
            ],
            $detail ?? []
        ));
    }

    public function update(int $logRawatInapId, ?string $information, ?int $dokterId)
    {
        $this->logRekamMedisRepository->updateById(
            $logRawatInapId,
            [
                'information' => $information,
                'dokter_id'   => $dokterId,
            ],
            LogType::RAWAT_INAP
        );
    }

    public function getByPendaftaran($id)
    {
        return $this->logRekamMedisRepository->getByPendaftaran($id, LogType::RAWAT_INAP);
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
