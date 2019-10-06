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
     * @param int $pasienId
     * @param int $instalasiId
     * @return mixed
     */
    public function createLogPendaftaran(int $pasienId, int $instalasiId)
    {
        return LogPendaftaran::create(
            [
                'nomor_pendaftaran' => $this->createNomorPendaftaran(),
                'pasien_id' => $pasienId,
                'nomor_rm' => '',
                'datetime' => date('Y-m-d H:i:s'),
                'user_id' => Auth::user()->id,
                'instalasi_id' => $instalasiId,
            ]
        );
    }

    protected function createNomorPendaftaran()
    {
        $defaultFormat = date('Ymd-');
        $getLastNomorPendaftaran = DB::table('log_pendaftaran')->select(DB::raw('IFNULL(MAX(nomor_pendaftaran),0) as id_max'))
            ->where('nomor_pendaftaran', 'like', '%'.$defaultFormat.'%')
            ->first();
        $resultNewNomorPendaftaran = $defaultFormat.str_pad(((int) (substr($getLastNomorPendaftaran->id_max, -4)) + 1), 4, '0', STR_PAD_LEFT);

        return $resultNewNomorPendaftaran;
    }
}
