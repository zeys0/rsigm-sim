<?php


namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\LogPendaftaran;
use App\LogTindakan;
use Composer\DependencyResolver\Request;
use Illuminate\Support\Facades\Session;

class LogPendaftaranRepository
{
    /**
     * Membuat log pendaftaran baru
     *
     * @param mixed  $pasienId      get id pasien
     * @param int    $instalasiId   get instalasi id
     * @param int    $unitId        get unit id
     * @param array  $information   get information
     * @param string $status_pasien Pasien Baru atau Pasien Lama
     * @param int    $referensi_id  get idodontogram
     *
     * @return mixed
     */
    public function create(
        $pasienId,
        int $instalasiId,
        int $unitId,
        array $information,
        string $status_pasien,
        int $referensi_id = null,
        string $pasienType = 'pasien',
        $dokterEksternal = null,
        $faskesEksternal = null,
        $uuid = null,
        $noSep = null,
        $noKartu = null,
        $tipe = 'UMUM'
    )
    {
        return LogPendaftaran::create(
            [
                'nomor_pendaftaran' => $this->createNomorPendaftaran(),
                'pasien_type' => $pasienType,
                'pasien_id' => (int)$pasienId,
                'nomor_rm' => '',
                'datetime' => date('Y-m-d H:i:s'),
                'user_id' => Auth::user()->id,
                'instalasi_id' => $instalasiId,
                'unit_id' => $unitId,
                'information' => json_encode($information),
                'referensi_id' => $referensi_id,
                'dokter_eksternal_id' => $dokterEksternal,
                'faskes_eksternal_id' => $faskesEksternal,
                'noSep' => $noSep,
                'noKartu' => $noKartu,
                'status_pasien' => $status_pasien,
                'uuid_satusehat' => $uuid,
                'tipe' => $tipe
            ]
        );
    }

    /**
     * Update referensi_id
     *
     * @param $id           id pendaftaran
     * @param $referensi_id id odontogram
     *
     * @return mixed
     */
    public function updateReferensiId($id, $referensi_id)
    {
        return LogPendaftaran::where('id', '=', $id)->update(
            [
                'referensi_id' => $referensi_id
            ]
        );
    }

    /**
     * Check referensi id jika tersedia
     *
     * @param $referensi_id
     *
     * @return boolean
     */
    public function checkReferensiId($referensi_id)
    {
        if ($referensi_id != 0) {
            return LogPendaftaran::where('referensi_id', '=', $referensi_id)->count() == 0 ? true : false;
        } else if ($referensi_id == 0) {
            return true;
        }
    }

    public function createNomorPendaftaran()
    {
        $defaultFormat = date('ymd-');
        $getLastNomorPendaftaran = DB::table('log_pendaftaran')->select(DB::raw('IFNULL(MAX(nomor_pendaftaran),0) as id_max'))
            ->where('nomor_pendaftaran', 'like', '%'.$defaultFormat.'%')
            ->first();
        $resultNewNomorPendaftaran = $defaultFormat.str_pad(((int) (substr($getLastNomorPendaftaran->id_max, -4)) + 1), 4, '0', STR_PAD_LEFT);

        return $resultNewNomorPendaftaran;
    }

    public function tarifPendaftaran($pendaftaranId, $pasienId, $tarifPendaftaran, $userId)
    {
            LogTindakan::create(
                [
                    'log_pendaftaran_id' => $pendaftaranId,
                    'log_id' => $pendaftaranId,
                    'tindakan_id' => $tarifPendaftaran->id,
                    'pasien_id' => $pasienId,
                    'kode_tindakan' => $tarifPendaftaran->kode_tindakan,
                    'nama_tindakan' =>$tarifPendaftaran->tindakan,
                    'log_type' => 'Pendaftaran',
                    'log_table' => 'log_pendaftaran',
                    'tarif_jenis_id' => 1,
                    'nama_tarif_jenis' => 'Tarif Umum',
                    'keterangan'  => '-',
                    'fixed_cost'  => $tarifPendaftaran->harga,
                    'laba'  => 0,
                    'variable_cost' => 0,
                    'total_cost'  => $tarifPendaftaran->harga,
                    'harga_jual' => $tarifPendaftaran->harga,
                    'tarif' => $tarifPendaftaran->harga,
                    'jasa_medis' => 0,
                    'tarif_pembulatan' => $tarifPendaftaran->harga,
                    'jumlah' => 1,
                    'total_tarif' => $tarifPendaftaran->harga,
                    'user_id' => $userId
                ]
            );
    }

    public function getInRangeWithStatus($tanggalAwal, $tanggalAkhir, $pasienId, $statusFinalisasi)
    {
        if ($statusFinalisasi == 'All') {
            return LogPendaftaran::where(DB::raw('LEFT(log_pendaftaran.datetime,10)'), '>=', date('Y-m-d', strtotime($tanggalAwal)))
                ->where(DB::raw('LEFT(log_pendaftaran.datetime,10)'), '<=', date('Y-m-d', strtotime($tanggalAkhir)))
                ->where(DB::raw('CONVERT(log_pendaftaran.pasien_id, CHAR(10))'), 'like', '%' . $pasienId . '%')
                ->with('pasien:id,nomor_rm,nama,kelamin')
                ->with('masterUnit');
        }
    }

    public function updateUuid($id, $uuid)
    {
        return LogPendaftaran::where('id', $id)->update(
            [
                'uuid_satusehat' => $uuid
            ]
        );
    }
}
