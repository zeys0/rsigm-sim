<?php

namespace App\Providers;

use App\Repositories\KaryawanRepository;
use Illuminate\Support\ServiceProvider;
use View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(KaryawanRepository $karyawanRepository)
    {
        View::composer(
            'components.forms.selects.dokter',
            function ($view) use ($karyawanRepository) {
                $view->with('dokterList', $karyawanRepository->getAllDokterAsOptions());
            }
        );
    }
}
