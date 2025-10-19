<?php

namespace App\Repositories;

use App\LogRadiologi;
use App\LogTindakan;
use App\LogTindakanKaryawan;
use App\RadiologiImage;
use App\Models\StatusTransaksi;
use Illuminate\Support\Facades\DB;

class LogRadiologiRepository implements LogRepository
{
    /**
     * Ambil data log Radiologi.
     *
     * @param integer $radiologiId Id radiologi
     *
     * @return mixed
     */
    public function get(int $radiologiId)
    {
        return LogRadiologi::where('id', '=', $radiologiId)->first();
    }

    /**
     * Ambil seluruh data log Radiologi untuk seorang pasien.
     *
     * @param int $pasienId Id Pasien
     *
     * @return mixed
     */
    public function getByPasien(int $pasienId)
    {
        return LogRadiologi::where('pasien_id', '=', $pasienId)->get();
    }

    /**
     * Mengambil data log radiologi diantara 2 tanggal.
     *
     * @param string $startDate Memberikan tanggal mulai data akan diambil
     * @param string $endDate   Memberikan tanggal akhir data akan diambil
     *
     * @return mixed
     */
    public function getInRange($startDate, $endDate, $status_finalisasi = 'Ready', $order = 'desc', $pasienId = null)
    {
        return LogRadiologi::where(DB::raw('LEFT(`log_radiologi`.`datetime`, 10)'), '>=', date('Y-m-d', strtotime($startDate)))
            ->where(DB::raw('LEFT(`log_radiologi`.`datetime`, 10)'), '<=', date('Y-m-d', strtotime($endDate)))
            ->whereNull('log_radiologi.deleted_at')
            ->when($status_finalisasi != 'All', function ($query1) use ($status_finalisasi) {
                return $query1->where('log_radiologi.status', $status_finalisasi);
            })
            ->when($pasienId != null, function ($query2) use ($pasienId) {
                return $query2->where(DB::raw('CONVERT(log_radiologi.pasien_id, CHAR(10))'), 'like', '%' . $pasienId . '%');
            })
            ->orderBy('log_radiologi.datetime', 'desc')
            ->with('pasien:id,nama,tanggal_lahir,nomor_rm,kelamin')
            ->with('pendaftaran:id,nomor_pendaftaran,datetime,tipe')
            ->with('teknik_radiologi:id,tindakan');
    }

    public function getInRangeWithStatus($startDate, $endDate, $status_finalisasi)
    {
        return LogRadiologi::where(
            DB::raw('LEFT(`log_radiologi`.`datetime`, 10)'),
            '>=',
            date(
                'Y-m-d',
                strtotime($startDate)
            )
        )
            ->where(
                DB::raw('LEFT(`log_radiologi`.`datetime`, 10)'),
                '<=',
                date(
                    'Y-m-d',
                    strtotime($endDate)
                )
            )
            ->where('status', $status_finalisasi)
            ->orderBy('log_radiologi.datetime', 'asc')
            ->with('pasien:id,nama,tanggal_lahir,nomor_rm,kelamin')
            ->with('pendaftaran:id,nomor_pendaftaran,datetime,tipe')
            ->with('teknik_radiologi:id,tindakan');
    }

    public function getByDate()
    {
        return LogRadiologi::orderBy('log_radiologi.datetime', 'desc')
            ->with('pasien:id,nama,tanggal_lahir,nomor_rm,kelamin')
            ->with('pendaftaran:id,nomor_pendaftaran,datetime,tipe')
            ->with('teknik_radiologi:id,tindakan')->get();
    }

    public function getByDateWithStatus($status_finalisasi)
    {
        return LogRadiologi::where('status', $status_finalisasi)
            ->orderBy('log_radiologi.datetime', 'desc')
            ->with('pasien:id,nama,tanggal_lahir,nomor_rm,kelamin')
            ->with('pendaftaran:id,nomor_pendaftaran,datetime,tipe')
            ->with('teknik_radiologi:id,tindakan')->get();
    }



    public function create(int $pendaftaranId, int $userId, int $pasienId, ?array $detail, $pasienType = 'pasien', int $jenisTarifId = 1)
    {
        return LogRadiologi::create(
            array_merge(
                [
                    'log_pendaftaran_id' => $pendaftaranId,
                    'datetime' => date('Y-m-d H:i:s'),
                    'user_id' => $userId,
                    'pasien_id' => $pasienId,
                    'information' => json_encode(array()),
                    'status' => StatusTransaksi::READY,
                    'pasien_type' => $pasienType,
                    'tarif_jenis_id' => $jenisTarifId
                ],
                $detail
            )
        );
    }

    public function getInRangeWithStatusPemeriksaan($startDate, $endDate, $jenis_pemeriksaan)
    {
        return LogRadiologi::where(
            DB::raw('LEFT(`log_radiologi`.`datetime`, 10)'),
            '>=',
            date(
                'Y-m-d',
                strtotime($startDate)
            )
        )
            ->where(
                DB::raw('LEFT(`log_radiologi`.`datetime`, 10)'),
                '<=',
                date(
                    'Y-m-d',
                    strtotime($endDate)
                )
            )
            ->where('teknik_radiologi_id', $jenis_pemeriksaan)
            ->whereNull('log_radiologi.deleted_at')
            ->orderBy('log_radiologi.datetime', 'desc')
            ->with('pasien:id,nama,tanggal_lahir,nomor_rm,kelamin')
            ->with('pendaftaran:id,nomor_pendaftaran,datetime')
            ->with('teknik_radiologi:id,tindakan');
    }

    /**
     * Update data log Radiologi.
     *
     * @param int         $logRadiologiId Id radiologi
     * @param string|null $information    Berisi informasi tambahan dari radiologi
     * @param int|null    $dokterId       Id Dokter
     * @param string|null $status         Status dari radiologi
     *
     * @return mixed
     */
    public function update(int $logRadiologiId, ?string $information, ?int $dokterId, ?string $status)
    {
        LogRadiologi::where('id', '=', $logRadiologiId)
            ->update(
                [
                    'information' => $information,
                    'dokter_id' => $dokterId,
                    'status' => $status,
                ]
            );

        $idLogTindakan = LogTindakan::where('log_id', '=', $logRadiologiId)
            ->where('log_type', '=', 'Radiologi')->pluck('id');

        foreach ($idLogTindakan as $log_tindakan_id) {
            LogTindakanKaryawan::where('log_tindakan_id', '=', $log_tindakan_id)
                ->update(
                    [
                        'karyawan_id' => $dokterId
                    ]
                );
        }
    }

    /**
     * Ambil data Radiologi Image.
     *
     * @param integer $radiologiId Id radiologi
     *
     * @return mixed
     */
    public function getImage(int $radiologiId)
    {
        return RadiologiImage::where('log_radiologi_id', '=', $radiologiId)
            ->with('log_radiologi:id,status')
            ->latest()->get();
    }
}
