<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use App\LogKlinikIntegrasi;
use Carbon\Carbon;

class LogKlinikIntegrasiRepository implements LogRepository
{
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
            return LogKlinikIntegrasi::with('pasien:id,nama,nomor_rm,kelamin')
                ->with('pendaftaran:id,nomor_pendaftaran')
                ->with('mahasiswa:id,name,username')
                ->where('status', '=', 'Ready');
        }
    }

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


    public function getInRange($startDate, $endDate, $status_finalisasi = 'Ready', $order = 'desc', $pasienId = null)
    {
        return LogKlinikIntegrasi::where(DB::raw('LEFT(`log_klinik_integrasi`.`tanggal`, 10)'), '>=', date('Y-m-d', strtotime($startDate)))
            ->where(DB::raw('LEFT(`log_klinik_integrasi`.`tanggal`, 10)'), '<=', date('Y-m-d', strtotime($endDate)))
            ->whereNull('log_klinik_integrasi.deleted_at')
            ->when($status_finalisasi != 'All', function ($query1) use ($status_finalisasi) {
                return $query1->where('log_klinik_integrasi.status', $status_finalisasi);
            })
            ->when($pasienId != null, function ($query2) use ($pasienId) {
                return $query2->where(DB::raw('CONVERT(log_klinik_integrasi.pasien_id, CHAR(10))'), 'like', '%' . $pasienId . '%');
            })
            ->when(Auth()->user()->tipe == 'Mahasiswa', function ($query3) {
                return $query3->where('log_klinik_integrasi.mahasiswa_id', '=', Auth()->user()->id);
            })
            ->orderBy('log_klinik_integrasi.tanggal', 'desc')
            ->with('pasien:id,nomor_rm,nama,kelamin,tanggal_lahir')
            ->with('getDokter:id,name')
            ->with('pendaftaran:id,nomor_pendaftaran,status_pasien,datetime,created_at')
            ->with('logBilling:id,pembayaran_jenis,log_pendaftaran_id,pasien_id')
            ->with('mahasiswa:id,name,username')
            ->with('dataIcd10')
            ->with('dataIcd9');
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
