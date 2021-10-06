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

    public function insertTindakan($dataTindakan ,$masterTarif, $tarif_jenis_id)
    {
        DB::beginTransaction();
        $pph = ($masterTarif->jasa_medis * $dataTindakan['jumlah']) / 2 * 0.05;
        try {
            $LogTindakanId  = LogTindakan::create(
                [ 
                    'log_type'          => 'Rawat Inap',
                    'log_table'         => 'log_rawat_inap',
                    'log_pendaftaran_id'=> $dataTindakan['log_pendaftaran_id'],
                    'tindakan_id'       => $dataTindakan['tindakan_id'],
                    'log_id'            => $dataTindakan['log_id'],
                    'pasien_id'         => $dataTindakan['pasien_id'],
                    'tarif_jenis_id'    => $tarif_jenis_id,
                    'keterangan'        => $dataTindakan['keterangan_tindakan'],
                    'kode_tindakan'     => $masterTarif->master_tindakan->kode_tindakan, 
                    'nama_tindakan'     => $masterTarif->master_tindakan->tindakan, 
                    'nama_tarif_jenis'  => $masterTarif->jenis_tarif->nama_tarif_jenis,
                    'fixed_cost'        => $masterTarif->fixed_cost,
                    'variable_cost'     => $masterTarif->variable_cost ,
                    'total_cost'        => $masterTarif->total_cost,  
                    'laba'              => $masterTarif->laba, 
                    'harga_jual'        => $masterTarif->harga_jual, 
                    'jasa_medis'        => $masterTarif->jasa_medis, 
                    'pph_pr'            => 0.05,
                    'pph_rp'            => $pph, 
                    'tarif'             => $masterTarif->tarif,
                    'tarif_pembulatan'  => $masterTarif->tarif_pembulatan, 
                    'jumlah'            => $dataTindakan['jumlah'], 
                    'total_tarif'       => $dataTindakan['biaya_tindakan'], 
                    'user_id'           => Auth::user()->id

                ]
            )->id;

            // simpan data total cost
            $total_cost = LogTindakan::where('log_type', '=', 'Rawat Inap')->where('log_id', '=', $dataTindakan['log_id'])->sum('total_tarif');
            RiwayatPasien::where('log_pendaftaran_id', '=', $dataTindakan['log_pendaftaran_id'])
                ->where('log_id', '=', $dataTindakan['log_id'])
                ->update(
                    [
                        'total_cost' => $total_cost
                    ]
                );

        
            for ($i = 0; $i < count($dataTindakan['tenaga_medis_id']); $i++) {
                $tes =  LogTindakanKaryawan::create(
                    [
                        'log_tindakan_id'   => $LogTindakanId,
                        'karyawan_id'       => $dataTindakan['tenaga_medis_id'][$i],
                        'sebagai'           => $dataTindakan['sebagai'][$i]
                    ]
                )->id;
            }

            RiwayatPasien::where('log_pendaftaran_id', '=', $dataTindakan['log_pendaftaran_id'])->where('log_type', '=', 'Rawat Inap')->where('log_id', '=', $dataTindakan['log_id'])->update(
                [
                    'log_status' => 'Ready'
                ]
            );

            DB::commit();
            $response = array(
                'status' => true,
                'message' => 'Update data sukses.',
                'note' => '',
            );
        } catch (\Exception $e) {
            DB::rollback();
            // something went wrong
            $response = array(
                'status' => false,
                'message' => 'Update data gagal.',
                'note' => $e->getMessage(),
            );
        }

        return $response;
    }

    public function deleteTindakan($id)
    {
        return LogTindakan::where('id', $id)->delete();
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

}
