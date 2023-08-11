<?php

namespace App\Providers;

use App\MasterTarif;
use App\MasterTindakan;
use App\Repositories\SidebarAuthRepository;
use App\Repositories\KaryawanRepository;
use App\Repositories\MahasiswaRepository;
use App\Repositories\LogRadiologiRepository;
use App\Repositories\MasterDataRepository;
use App\Repositories\MasterObatRepository;
use App\Repositories\MasterUnitRepository;
use App\Repositories\MasterJenisTarifRepository;
use Illuminate\Support\ServiceProvider;
use App\Services\MasterDataService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

use App\PasienJenis;
use App\Repositories\IcdRepository;

class AppServiceProvider extends ServiceProvider
{

    public function register()
    {
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(
        KaryawanRepository $karyawanRepository,
        MasterUnitRepository $masterUnitRepository,
        MahasiswaRepository $mahasiswaRepository,
        LogRadiologiRepository $logRadiologiRepository,
        MasterDataService $masterDataService,
        MasterDataRepository $masterDataRepository,
        MasterObatRepository $masterObatRepository,
        MasterJenisTarifRepository $masterJenisTarifRepository,
        SidebarAuthRepository $sidebarAuthRepository,
        IcdRepository $icdRepository
    ) {
        if(env('FORCE_HTTPS', true)==true) {
            // URL::forceScheme('https');
            $this->app['request']->server->set('HTTPS', true);
        }

        View::composer(
            'components.forms.selects.dokter',
            function ($view) use ($karyawanRepository) {
                $view->with('dokterList', $karyawanRepository->getAllDokterAsOptions());
            }
        );

        View::composer(
            'components.forms.selects.unit',
            function ($view) use ($masterUnitRepository) {
                $view->with('unitList', $masterUnitRepository->getAllUnitAsOptions());
            }
        );

        View::composer(
            'components.forms.selects.departemen',
            function ($view) use ($masterDataRepository) {
                $view->with('departemenList', $masterDataRepository->getAllDepartmentsAsOptions());
            }
        );

        View::composer(
            'components.forms.selects.perawat',
            function ($view) use ($karyawanRepository) {
                $view->with('perawatList', $karyawanRepository->getAllPerawatAsOptions());
            }
        );

        View::composer(
            'components.forms.selects.mahasiswa',
            function ($view) use ($mahasiswaRepository) {
                $view->with('mahasiswaList', $mahasiswaRepository->getAllMahasiswaAsOptions());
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
        View::composer(
            'pages.tindakan.form_tindakan',
            function ($view) use ($masterDataService) {
                $view->with('tindakanList', $masterDataService->getTindakan($view->getData()['log_type'], $view->getData()['master_tarif_id']));
            }
        );

        View::composer(
            'pages.tindakan.form_tindakan',
            function ($view) use ($karyawanRepository) {
                $view->with('dokterList', $karyawanRepository->getAllDokter());
            }
        );

        View::composer(
            'pages.tindakan.form_tindakan',
            function ($view) use ($karyawanRepository) {
                $view->with('tenagaMedisList', $karyawanRepository->getTenagaMedis());
            }
        );

        View::composer(
            'pages.tindakan.form_tindakan_v2',
            function ($view) use ($karyawanRepository) {
                $view->with('tenagaMedisList', $karyawanRepository->getTenagaMedis());
            }
        );

        View::composer(
            'pages.rujukan.form_rujukan_eksternal',
            function ($view) use ($karyawanRepository) {
                $view->with('dokterList', $karyawanRepository->getAllDokter());
            }
        );

        View::composer(
            'pages.rujukan.edit_rujukan_eksternal',
            function ($view) use ($karyawanRepository) {
                $view->with('dokterList', $karyawanRepository->getAllDokter());
            }
        );

        View::composer(
            'pages.odontogram.form_odontogram',
            function ($view) use ($masterDataService) {
                $view->with('tindakanList', $masterDataService->getTindakan('IGD', '0'));
            }
        );

        View::composer(
            'pages.odontogram.form_odontogram_v2',
            function ($view) use ($masterDataService) {
                $view->with('tindakanList', $masterDataService->getTindakan('IGD', '0'));
            }
        );

        View::composer(
            'pages.tindakan.form_tindakan_v2',
            function ($view) use ($masterDataService) {
                $view->with('tindakanList', $masterDataService->getTindakan('IGD', '0'));
            }
        );

        View::composer(
            'pages.odontogram.form_odontogram',
            function ($view) use ($masterDataService) {
                $view->with('diagnosaList', $masterDataService->getDiagnosa('odontogram'));
            }
        );

        View::composer(
            'pages.odontogram.form_odontogram_v2',
            function ($view) use ($masterDataService) {
                $view->with('diagnosaList', $masterDataService->getDiagnosa('odontogram'));
            }
        );

        View::composer(
            'components.forms.selects.diagnosa',
            function ($view) use ($masterDataRepository) {
                $view->with('diagnosaList', $masterDataRepository->getAllDiagAsOptions());
            }
        );

        View::composer(
            'components.admin.sidebar',
            function ($view) use ($sidebarAuthRepository) {
                $view->with('userMenuList',  $sidebarAuthRepository->getUsersMenu(Auth::id()));
            }
        );

        View::composer(
            'components.admin.sidebar',
            function ($view) use ($sidebarAuthRepository) {
                foreach ($view->getData()['userMenuList'] as $users_menu_id) {
                    $dataUserMenuId[$users_menu_id->users_menu->menu_name] = $sidebarAuthRepository->getSubUserMenu(Auth::id(), $users_menu_id->users_menu->id);
                }
                $view->with('userSubMenuList', $dataUserMenuId);
            }
        );

        View::composer(
            'components.forms.selects.obat',
            function ($view) use ($masterObatRepository) {
                $view->with('obatList', $masterObatRepository->getAllObatAsOptions());
            }
        );

        view::composer(
            'pages.bahan.form_bahan',
            function ($view) use ($masterDataService) {
                $view->with('bahanList', $masterDataService->getBahan());
            }
        );

        View::composer(
            'pages.resep.form_resep',
            function ($view) use ($masterDataService) {
                $view->with('obatList', $masterDataService->getObat());
            }
        );

        View::composer(
            'pages.tindakan.umum.tindakan_umum',
            function ($view) use ($masterJenisTarifRepository) {
                $view->with('jenisTarifList', $masterJenisTarifRepository->getAllJenisTarif());
            }
        );

        View::composer(
            'pages.radiologi.teknikRadiologi',
            function ($view) use ($masterJenisTarifRepository) {
                $view->with('jenisTarifList', $masterJenisTarifRepository->getAllJenisTarif());
            }
        );

        View::composer(
            'pages.pasien.form_pendaftaran',
            function ($view) {
                $view->with('dataPasienJenis', PasienJenis::orderBy('nama_pasien_jenis')->get());
            }
        );

        View::composer(
            'components.forms.icd.icd9',
            function ($view) use ($icdRepository) {
                $view->with('dataIcd9', $icdRepository->getIcd9List());
            }
        );

        View::composer(
            'components.forms.icd.icd10',
            function ($view) use ($icdRepository) {
                $view->with('dataIcd10', $icdRepository->getIcd10List());
            }
        );

        View::composer(
            'pages.tindakan.form_tindakan_lab_dental_rujukan',
            function ($view) {
                // $listTindakan = MasterTindakan::whereHas('masterTarif', function($masterTarif) {
                //     $masterTarif->where('lab_cost', '>', 0);
                // })
                $listTindakan = MasterTarif::where('lab_cost', '>', 0)->get();
                $view->with('listTindakan', $listTindakan);
            }
        );
    }
}
