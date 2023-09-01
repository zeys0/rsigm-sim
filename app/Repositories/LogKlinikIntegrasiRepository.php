<?php

namespace App\Repositories;

use DB;
use App\LogKlinikIntegrasi;
use Carbon\Carbon;

class LogKlinikIntegrasiRepository implements LogRepository
{
    /**
     * Ambil data log Rawat Inap
     *
     * @param int $klinikIntegrasiId
     *
     * @return mixed
     */
    public function get(int $klinikIntegrasiId)
    {
        return LogKlinikIntegrasi::where('id', '=', $klinikIntegrasiId)->first();
    }

    public function getLog()
    {
        if(Auth()->user()->tipe == 'Mahasiswa') {
            return LogKlinikIntegrasi::with('pasien:id,nama,nomor_rm,kelamin')
                ->with('pendaftaran:id,nomor_pendaftaran')
                ->with('mahasiswa:id,name,username')
                ->where('mahasiswa_id', '=', Auth()->user()->id)
                ->where('status', '=', 'Ready');
        } else {
            return LogKlinikIntegrasi::with('pasien:id,nama,nomor_rm,kelamin,tanggal_lahir')
                ->with('pendaftaran:id,nomor_pendaftaran,status_pasien,datetime')
                ->with('logBilling:id,pembayaran_jenis,log_pendaftaran_id,pasien_id')
                ->with('icd10:id,nama_icd10')
                ->with('icd9:id,nama_icd9')
                ->with('getDokter')
                ->with('mahasiswa:id,name,username')
                ->where('status', '=', 'Ready');
        }
    }

    /**
     * Membuat log Klinik Integrasi baru.
     *
     * @param int        $pendaftaranId
     * @param int        $userId
     * @param int        $pasienId
     * @param array|null $detail
     *
     * @return mixed
     */
    public function create(int $pendaftaranId, int $userId, int $pasienId, ?array $detail)
    {
        return LogKlinikIntegrasi::create(
            array_merge(
                [
                    'log_pendaftaran_id'=> $pendaftaranId,
                    'datetime'          => date('Y-m-d H:i:s'),
                    'user_id'           => $userId,
                    'pasien_id'         => $pasienId,
                    'information'       => json_encode(array())
                ],
                $detail
            )
        );
    }

    /**
     * Update data log Klinik Integrasi.
     *
     * @param int         $logKlinikIntegrasi
     * @param string|null $information
     * @param int|null    $dokterId
     * @param string|null $status
     *
     * @return none
     */
    public function update(int $logKlinikIntegrasi, ?string $information, ?int $dokterId, ?string $status = StatusTransaksi::READY)
    {
        LogKlinikIntegrasi::where('id', '=', $logKlinikIntegrasi)
            ->update(
                [
                    'information' => $information,
                    'supervisor_id' => $dokterId,
                    'status' => $status,
                ]
            );
    }


    /**
     * Mengambil data log Klinik Integrasi diantara 2 tanggal.
     *
     * @param string $startDate
     * @param string $endDate
     * @param string $poli      get nama poli
     *
     * @return mixed
     */
    public function getInRange($startDate, $endDate, $pasienId)
    {

        return LogKlinikIntegrasi::where(
            DB::raw('LEFT(`log_klinik_integrasi`.`created_at`, 10)'),
            '>=',
            date(
                'Y-m-d',
                strtotime($startDate)
            )
        )
            ->where(
                DB::raw('LEFT(`log_klinik_integrasi`.`created_at`, 10)'),
                '<=',
                date(
                    'Y-m-d',
                    strtotime($endDate)
                )
            )
            ->where(DB::raw('CONVERT(log_klinik_integrasi.pasien_id, CHAR(10))'), 'like', '%' . $pasienId . '%')
            ->with('pasien:id,nomor_rm,nama,kelamin,tanggal_lahir')
            ->with('getDokter:id,name')
            ->with('pendaftaran:id,nomor_pendaftaran,status_pasien,datetime')
            ->with('logBilling:id,pembayaran_jenis,log_pendaftaran_id,pasien_id')
            ->with('mahasiswa:id,name,username')
            ->with('dataIcd10')
            ->with('dataIcd9');
            // ->with(['pasien:id,nomor_rm,nama,kelamin,tanggal_lahir','dokter:id,name','logBilling:id,pembayaran_jenis,log_pendaftaran_id,pasien_id','mahasiswa:id,name,username','getDataIcd10','dataIcd9','pendaftaran:id,nomor_pendaftaran,status_pasien,datetime']);
    }


    public function importData($pendaftaranId, $data)
    {
        $information = [];
        return LogKlinikIntegrasi::create(
            [
                'log_pendaftaran_id' => $pendaftaranId,
                'unit_id' => 20,                        // id master unit untuk klinik integrasi
                'tanggal' => Carbon::parse($data->tanggal)->format('Y-m-d'),
                'user_id' => Auth()->user()->id,
                'mahasiswa_id' => $data->operator_id,
                'supervisor_id' => $data->idpetugas,
                'pasien_id' => $data->idpasien,
                'ok1' => 'ok1',                         //next fix
                'tanggal_ok1' => null,
                'ok2' => 'ok2',                         //next fix
                'tanggal_ok2' => null,
                'information' => json_encode($information),
                'status' => ($data->status == null) ? 'Ready' : $data->status,
            ]
        );
    }


}
