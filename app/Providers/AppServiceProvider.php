<?php

namespace App\Providers;

use App\Repositories\KaryawanRepository;
use App\Repositories\LogRadiologiRepository;
use Illuminate\Support\ServiceProvider;
use View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register()
    {
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(KaryawanRepository $karyawanRepository, LogRadiologiRepository $logRadiologiRepository)
    {
        View::composer(
            'components.forms.selects.dokter',
            function ($view) use ($karyawanRepository) {
                $view->with('dokterList', $karyawanRepository->getAllDokterAsOptions());
            }
        );
        View::composer(
            'components.forms.lists.riwayat_dosis_radiologi',
            function ($view) use ($logRadiologiRepository) {
                $pasienId = $view->getData()['value']['pasien_id'];
                $view->with('logRadiologiList', $logRadiologiRepository->getByPasien($pasienId));
            }
        );
        View::composer(
            'components.forms.lists.image_list_radiologi',
            function ($view) use ($logRadiologiRepository) {
                $pasienId = $view->getData()['value']['pasien_id'];
                $view->with('logRadiologiList', $logRadiologiRepository->getImage($pasienId));
            }
        );
        View::composer(
            'pages.pasien.form_kunjungan_pasien',
            function ($view) use ($karyawanRepository) {
                $view->with('dokterList', $karyawanRepository->getAllDokter());
            }
        );
    }
}
