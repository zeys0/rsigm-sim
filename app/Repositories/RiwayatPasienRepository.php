<?php


namespace App\Repositories;

use App\RiwayatPasien;

class RiwayatPasienRepository
{
    /**
     * @param int $pendaftaranId
     * @param int $pasienId
     * @param string $nomorRm
     * @param string $logType
     * @param string $logTable
     * @param int $logId
     * @param $referensi
     * @return array
     */
    public function create(int $pendaftaranId, int $unitId, int $pasienId, string $nomorRm, string $logType, string $logTable, int $logId, ?string $referensi, $status=null, $total=null, string $pasienType = 'pasien', $dokter = null, $faskes = null)
    {
        switch ($unitId) {
            case 8:
                $sort   = 98;
                break;
            case 17:
                $sort   = 99;
                break;
            default:
                $sort   = 0;
                break;
        }

        $resultRiwayatPasienCreated = RiwayatPasien::create(
            [
                'log_pendaftaran_id'    => $pendaftaranId,
                'unit_id'               => $unitId,
                'pasien_type'           => $pasienType,
                'pasien_id'             => $pasienId,
                'nomor_rm'              => $nomorRm,
                'log_type'              => $logType,
                'log_table'             => $logTable,
                'log_id'                => $logId,
                'log_status'            => ($status==null ? 'Ready' : 'Done'),
                'nomor_referensi'       => $referensi,
                'datetime'              => date('Y-m-d H:i:s'),
                'sort_riwayat_pasien'   => $sort,
                'total_cost'            => ($total==null ? 0 : $total),
                'dokter_eksternal_id'   => $dokter,
                'faskes_eksternal_id'   => $faskes
            ]
        );

        return $resultRiwayatPasienCreated;
    }

    /**
     * @param string $logType
     * @param int $logId
     * @return mixed
     */
    function get(string $logType, int $logId)
    {
        return RiwayatPasien::where('log_type', '=', $logType)->where('log_id', '=', $logId)->firstOrFail();
    }

    /**
     * Fungsi untuk memasukkan total cost ke riwayat pasien
     *
     * @param integer $logpendaftaranid menerima id riwayat pasien
     * @param integer $logid            menerima id riwayat pasien
     * @param integer $totalCost        menerima total cost
     *
     * @return mixed
     */
    public static function insertTotalCost($logpendaftaranid, $logid, $totalCost)
    {
        $cost = RiwayatPasien::where('log_pendaftaran_id', '=', $logpendaftaranid)->where('log_id', '=', $logid);
        return $cost->update(
            [
                'total_cost' => $totalCost
            ]
        );
    }

    public static function changeStatusPendaftaran($logPendaftaran, $logId)
    {
        RiwayatPasien::where('log_pendaftaran_id', $logPendaftaran)->where('log_id', $logId)
            ->update(
                [
                    'log_status' => 'Done'
                ]
            );
    }
}
