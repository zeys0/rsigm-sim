<?php


namespace App\Repositories;

use DB;
use Auth;
use App\LogPendaftaran;
use Illuminate\Support\Facades\Session;

class LogPendaftaranRepository
{
    /**
     * Membuat log pendaftaran baru
     *
     * @param mixed $pasienId     get id pasien
     * @param int   $instalasiId  get instalasi id
     * @param int   $unitId       get unit id
     * @param array $information  get information
     * @param int   $referensi_id get idodontogram
     * 
     * @return mixed
     */
    public function create($pasienId, int $instalasiId, int $unitId, array $information, int $referensi_id = null)
    {
        return LogPendaftaran::create(
            [
                'nomor_pendaftaran' => $this->createNomorPendaftaran(),
                'pasien_id' => (int)$pasienId,
                'nomor_rm' => '',
                'datetime' => date('Y-m-d H:i:s'),
                'user_id' => Auth::user()->id,
                'instalasi_id' => $instalasiId,
                'unit_id' => $unitId,
                'information' => json_encode($information),
                'referensi_id' => $referensi_id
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
        return LogPendaftaran::where('referensi_id', '=', $referensi_id)->count() == 0 ? true : false;
    }

    protected function createNomorPendaftaran()
    {
        $defaultFormat = date('ymd-');
        $getLastNomorPendaftaran = DB::table('log_pendaftaran')->select(DB::raw('IFNULL(MAX(nomor_pendaftaran),0) as id_max'))
            ->where('nomor_pendaftaran', 'like', '%'.$defaultFormat.'%')
            ->first();
        $resultNewNomorPendaftaran = $defaultFormat.str_pad(((int) (substr($getLastNomorPendaftaran->id_max, -4)) + 1), 4, '0', STR_PAD_LEFT);

        return $resultNewNomorPendaftaran;
    }
}
