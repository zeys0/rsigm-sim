<?php

namespace App\Repositories;

use DB;
use App\Models\StatusTransaksi;
use Illuminate\Support\Facades\Auth;

use App\Users;
use App\MasterUnit;
use App\LogTindakan;
use App\MasterTarif; 
use App\LogSpesialis;
use App\RiwayatPasien;
use App\MasterSpesialisTindakan;
use App\LogTindakanKaryawan;

class LogSpesialisRepository implements LogRepository
{
    /**
     * Membuat log Spesialis baru.
     *
     * @param int        $pendaftaranId
     * @param int        $userId
     * @param int        $pasienId
     * @param array|null $detail
     *
     * @return mixed
     */
    public function create(int $pendaftaranId, int $userId, int $pasienId, ?array $detail, $status=null)
    {
        return LogSpesialis::create(
            array_merge(
                [
                    'log_pendaftaran_id'=> $pendaftaranId,
                    'datetime'          => date('Y-m-d H:i:s'),
                    'user_id'           => $userId,
                    'pasien_id'         => $pasienId,
                    'information'       => json_encode(array()),
                    'status'            => ($status==null ? StatusTransaksi::READY : StatusTransaksi::DONE)
                ],
                $detail
            )
        );
    }

    /**
     * Update data log Spesialis.
     *
     * @param int         $logSpesialisId
     * @param string|null $information
     * @param int|null    $dokterId
     * @param string|null $status
     *  
     * @return none
     */
    public function update(int $logSpesialisId, ?string $information, ?int $dokterId, ?string $status = StatusTransaksi::READY)
    {
        LogSpesialis::where('id', '=', $logSpesialisId)
            ->update(
                [
                    'information' => $information,
                    'dokter_id' => $dokterId,
                    'status' => $status,
                ]
            );
    }

    /**
     * Ambil data log Spesialis
     *
     * @param int $logSpesialisId
     * 
     * @return mixed
     */
    public function get(int $logSpesialisId)
    {
        return LogSpesialis::where('id', '=', $logSpesialisId)->first();
    }

    /**
     * Mengambil data log Spesialis diantara 2 tanggal.
     *
     * @param string $startDate
     * @param string $endDate
     * @param string $poli      get nama poli
     *
     * @return mixed
     */
    public function getInRange($startDate, $endDate, $poli)
    {
        return LogSpesialis::where(DB::raw('LEFT(`log_spesialis`.`datetime`, 10)'), '>=', date('Y-m-d', strtotime($startDate)))->where(DB::raw('LEFT(`log_spesialis`.`datetime`, 10)'), '<=', date('Y-m-d', strtotime($endDate)))->where('log_spesialis.unit_id', $poli)
            ->with('pasien:id,nomor_rm,nama,kelamin')
            ->with('dokter:id,name')
            ->with('pendaftaran:id,nomor_pendaftaran')
            ->orderBy('log_spesialis.datetime', 'asc');
    }

    public function getInRangeWithStatus($startDate, $endDate, $poli, $status)
    {
        return LogSpesialis::where(DB::raw('LEFT(`log_spesialis`.`datetime`, 10)'), '>=', date('Y-m-d', strtotime($startDate)))->where(DB::raw('LEFT(`log_spesialis`.`datetime`, 10)'), '<=', date('Y-m-d', strtotime($endDate)))->where('log_spesialis.unit_id', $poli)->where('status', $status)
            ->with('pasien:id,nomor_rm,nama,kelamin')
            ->with('pendaftaran:id,nomor_pendaftaran')
            ->orderBy('log_spesialis.datetime', 'asc');
    }

    public function getInRangeWithDokterAndPasien($startDate, $endDate, $pasienId, $status_finalisasi, $poli)
    {
        if ($status_finalisasi == 'All') {
            return LogSpesialis::where(DB::raw('LEFT(log_spesialis.datetime,10)'), '>=', date('Y-m-d', strtotime($startDate)))
                ->where(DB::raw('LEFT(log_spesialis.datetime,10)'), '<=', date('Y-m-d', strtotime($endDate)))
                ->where('log_spesialis.unit_id', $poli)
                ->where(DB::raw('CONVERT(log_spesialis.pasien_id, CHAR(10))'), 'like', '%' . $pasienId . '%')
                ->with('pasien:id,nomor_rm,nama,kelamin')
                ->with('pasien_luar')
                ->with('pendaftaran:id,nomor_pendaftaran')
                ->with('dokter:id,name');
        }
    }

    public function getByDate($poli)
    {
        return LogSpesialis::with(['pasien', 'pasien_luar'])
            ->with('pendaftaran:id,nomor_pendaftaran')
            ->where('log_spesialis.unit_id', $poli)
            ->orderBy('log_spesialis.datetime', 'desc');
    }

    public function getByDateWithStatus($status_finalisasi, $poli)
    {
        return LogSpesialis::with(['pasien', 'pasien_luar'])
            ->with('pendaftaran:id,nomor_pendaftaran')
            ->where('log_spesialis.status', $status_finalisasi)->where('log_spesialis.unit_id', $poli)
            ->orderBy('log_spesialis.datetime', 'desc');
    }

    public function simpanTindakan($request)
    {
        DB::beginTransaction();
        try {
            $dokterCheck = Users::where('id', $request->tenaga_medis_id)->value('spesialis_id');
            if ($request->unit_id == '13') {
                $jenisTarif = 2;
                $masterTarif = MasterTarif::where('tindakan_id', $request->tindakan_id)
                ->where('tarif_jenis_id', $jenisTarif) //2 adalah tarif spesialis
                ->with('masterTindakan')
                ->first();
            } else {
                if ($dokterCheck == null) {
                    $jenisTarif  = 1 ; 
                    $masterTarif = MasterTarif::where('tindakan_id', $request->tindakan_id)
                        ->where('tarif_jenis_id', $jenisTarif)
                        ->with('masterTindakan')->first();
                } else {
                    $listTindakan = MasterSpesialisTindakan::where('master_spesialis_id', $dokterCheck)->pluck('master_tindakan_id');
                    if ($listTindakan->contains($request->tindakan_id)) {
                        $jenisTarif  = 2;
                        $masterTarif = MasterTarif::where('tindakan_id', $request->tindakan_id)
                            ->where('tarif_jenis_id', $jenisTarif)
                            ->with('masterTindakan')->first();
                    } else {    
                        $jenisTarif  = 1 ; 
                        $masterTarif = MasterTarif::where('tindakan_id', $request->tindakan_id)
                        ->where('tarif_jenis_id', $jenisTarif)
                        ->with('masterTindakan')->first();
                    }
                }
            }

            if ($dokterCheck == null && $masterTarif == null) {
                return false;
            }

            $LogTindakanId = LogTindakan::create( 
                [
                    'log_type'          => 'Spesialis',
                    'log_table'         => 'log_spesialist',
                    'log_pendaftaran_id'=> $request->log_pendaftaran_id,
                    'log_id'            => $request->spesialis_id,
                    'pasien_id'         => $request->pasien_id,
                    'tindakan_id'       => $request->tindakan_id,
                    'tarif_jenis_id'    => $jenisTarif,
                    'keterangan'        => $request->keterangan_tindakan,
                    'kode_tindakan'     => $masterTarif->masterTindakan->kode_tindakan, 
                    'nama_tindakan'     => $masterTarif->masterTindakan->tindakan, 
                    'nama_tarif_jenis'  => $masterTarif->jenisTarif->nama_tarif_jenis,
                    'fixed_cost'        => $masterTarif->fixed_cost,
                    'variable_cost'     => $masterTarif->variable_cost ,
                    'total_cost'        => $masterTarif->total_cost,  
                    'laba'              => $masterTarif->laba, 
                    'harga_jual'        => $masterTarif->harga_jual, 
                    'jasa_medis'        => $masterTarif->jasa_medis,  
                    'tarif'             => $masterTarif->tarif,
                    'tarif_pembulatan'  => $masterTarif->tarif_pembulatan, 
                    'user_id'           => Auth::user()->id
                ]
            )->id;

            // simpan data total cost
            $total_cost = LogTindakan::where('log_type', '=', 'Spesialis')->where('log_id', '=', $request->spesialis_id)->sum('tarif_pembulatan');
            RiwayatPasien::where('log_pendaftaran_id', '=', $request->log_pendaftaran_id)
                ->where('log_id', '=', $request->spesialis_id)
                ->update(
                    [
                        'total_cost' => $total_cost
                    ]
                );

            if (!empty($request->tenaga_medis_id)) {
                for ($i=0; $i < count($request->tenaga_medis_id); $i++) { 
                    LogTindakanKaryawan::create(
                        [
                            'log_tindakan_id'   => $LogTindakanId,
                            'karyawan_id'       => $request->tenaga_medis_id[$i],
                            'sebagai'           => $request->sebagai[$i]
                        ]
                    );
                }
            }
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollback();
            return false;
        }
        
    }

}
