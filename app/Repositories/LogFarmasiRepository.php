<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use App\LogResepDetail; 
use App\LogFarmasi;
use App\LogFarmasiDetail; 
use App\RiwayatPasien;
use Symfony\Component\HttpFoundation\Request;
use Illuminate\Support\Facades\Auth;

class LogFarmasiRepository
{
    /**
     * Fungsi untuk membuat log farmasi
     * 
     * @param integer $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * 
     * @return mixed
     */
    public function create($idPendaftaran)
    {
        try { 
            DB::beginTransaction();
            $farmasi = LogFarmasi::create(
                [
                    'log_pendaftaran_id' => $idPendaftaran,
                    'log_resep_id' => 0,
                    'user_id' => Auth::user()->id,
                ]
            );
            DB::commit();
            return $farmasi->id;
        } catch (\Exception $e) {
            DB::rollback();
            throw new $e;
        } 
    }

    public function getDataObat($log_farmasi_id)
    {
        $getFarmasiObat = LogFarmasiDetail::where('log_farmasi_id', $log_farmasi_id)->get();
        return $getFarmasiObat;
    }
    public function getDataAntrian($logPendaftaranId)
    {
        return LogFarmasi::where('log_farmasi.deleted_at', '=', null)
            ->with('pendaftaran:id,datetime,nomor_pendaftaran')
            ->with('pendaftaran.pasien:id,kelamin,nomor_rm,nama')
            ->with('pendaftaran.pasien_luar:id,nama,kelamin')
            ->whereIn('log_pendaftaran_id', $logPendaftaranId);

    }

    public function getLogIdPendaftaran()
    {
        return DB::select("SELECT log_pendaftaran_id FROM log_farmasi WHERE log_resep_id > 0 AND log_pendaftaran_id IN (SELECT log_pendaftaran_id FROM riwayat_pasien WHERE log_status = 'Ready' and log_type = 'Farmasi')");
    }

    public function getReadyFarmasiId($logPendaftaranId) 
    {
        return DB::select("SELECT log_pendaftaran_id FROM riwayat_pasien a WHERE a.log_type = 'Farmasi' and a.log_status = 'Ready' and a.log_pendaftaran_id = $logPendaftaranId and EXISTS (SELECT * FROM riwayat_pasien WHERE log_pendaftaran_id = $logPendaftaranId and (log_type NOT IN ('Farmasi') OR ('Billing') ) and log_status = 'Done')");
    }

    public function getInRangeWithPasien($startDate, $endDate, $pasienId, $status_finalisasi)
    {
        if ($status_finalisasi == 'All') {
            return LogFarmasi::where(DB::raw('LEFT(log_farmasi.created_at,10)'), '>=', date('Y-m-d', strtotime($startDate)))
                ->where(DB::raw('LEFT(log_farmasi.created_at,10)'), '<=', date('Y-m-d', strtotime($endDate)))
                ->where(DB::raw('log_farmasi.log_resep_id'), '>', '0')
                ->with('pendaftaran:id,nomor_pendaftaran')
                ->with('pendaftaran.pasien:id,nomor_rm,nama,kelamin') 
                ->with('pendaftaran.pasien_luar:id,nama,kelamin'); 
        }
    }

} 
