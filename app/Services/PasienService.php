<?php


namespace App\Services;


use App\Pasien;

class PasienService
{
    public function isPasienIdentityRegistered($ktp, $sim, $passport)
    {
        $pasienList = Pasien::where(
            function ($query) use ($ktp, $sim, $passport) {
                if (!empty($ktp)) {
                    $query->orWhere('ktp', '=', $ktp);
                }
                if (!empty($sim)) {
                    $query->orWhere('sim', '=', $sim);
                }
                if (!empty($passport)) {
                    $query->orWhere('passport', '=', $passport);
                }
            }
        )->where('deleted_at', '=', null)->get();

        return count($pasienList) > 0;
    }
}
