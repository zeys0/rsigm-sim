<?php

namespace App\Providers;

use App\MasterTarif;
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
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

use App\PasienJenis;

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
        MasterJenisTarifRepository $masterJenisTarifRepository
    ) {
        if(env('FORCE_HTTPS', true)==true) {
            // URL::forceScheme('https');
            $this->app['request']->server->set('HTTPS', true);
        }

        DB::listen(function ($query) {
            if ($query->time>100) {
                Log::channel('logDB')->info($query->time . ' milliseconds', [
                    "latency" => $query->time,
                    "query" => $query->sql
                ]);
            }
        });

        View::composer(
            'components.forms.selects.dokter',
            function ($view) use ($karyawanRepository) {
                $selectedID = $view->getData()['data'][$view->getData()['formItem']['name']] ?? null;
                $selectedText = null;
                if ($selectedID) {
                    $dokter = $karyawanRepository->getNakesByID($selectedID);
                    $selectedText = $dokter ? $dokter->name : null;
                }
                $view->with('selected', compact('selectedID', 'selectedText'));
            }
        );

        View::composer(
            'components.forms.selects.perawat',
            function ($view) use ($karyawanRepository) {
                $selectedID = $view->getData()['data'][$view->getData()['formItem']['name']] ?? null;
                $selectedText = null;
                if ($selectedID) {
                    $dokter = $karyawanRepository->getNakesByID($selectedID);
                    $selectedText = $dokter ? $dokter->name : null;
                }
                $view->with('selected', compact('selectedID', 'selectedText'));
            }
        );

        View::composer(
            'components.forms.selects.nakes',
            function ($view) use ($karyawanRepository) {
                $selectedID = $view->getData()['data'][$view->getData()['formItem']['name']] ?? null;
                $selectedText = null;
                if ($selectedID) {
                    $dokter = $karyawanRepository->getNakesByID($selectedID);
                    $selectedText = $dokter ? $dokter->name : null;
                }
                $view->with('selected', compact('selectedID', 'selectedText'));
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
            'components.forms.selects.mahasiswa',
            function ($view) use ($mahasiswaRepository) {
                $view->with('mahasiswaList', $mahasiswaRepository->getAllMahasiswaAsOptions());
            }
        );

        View::composer(
            'components.forms.lists.riwayat_dosis_radiologi',
            function ($view) use ($logRadiologiRepository) {
                $value = $view->getData()['value'] ?? null;
                $pasienId = is_array($value) ? ($value['pasien_id'] ?? null) : null;
                $view->with('logRadiologiList', $pasienId ? $logRadiologiRepository->getByPasien($pasienId) : collect());
            }
        );
        View::composer(
            'components.forms.lists.image_list_radiologi',
            function ($view) use ($logRadiologiRepository) {
                $value = $view->getData()['value'] ?? null;
                $pasienId = is_array($value) ? ($value['pasien_id'] ?? null) : null;
                $view->with('radiologiImage', $pasienId ? $logRadiologiRepository->getImage($pasienId) : collect());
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
            function ($view) use ($masterDataService, $karyawanRepository) {
                $data = $view->getData();
                $logType = $data['log_type'] ?? null;
                $masterTarifId = $data['master_tarif_id'] ?? null;

                $view->with('tindakanList', $masterDataService->getTindakan($logType, $masterTarifId))
                    ->with('dokterList', $karyawanRepository->getAllDokter())
                    ->with('tenagaMedisList', $karyawanRepository->getTenagaMedis());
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
                $view->with('tindakanList', $masterDataService->getTindakan('IGD', '0'))
                    ->with('diagnosaList', $masterDataService->getDiagnosa('odontogram'));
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
            function ($view) {
                $view->with('userMenuList', Session::get('sidebarMenu'));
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
                $listPasien = cache()->remember('all_pasien', now()->addHours(24), function() {
                    return PasienJenis::orderBy('nama_pasien_jenis')->get();
                });
                $view->with('dataPasienJenis', $listPasien);
            }
        );

        View::composer(
            'pages.tindakan.form_tindakan_lab_dental_rujukan',
            function ($view) {
                $listTindakan = cache()->remember('master_tarif_lab_cost', now()->addHours(24), function() {
                    return MasterTarif::where('lab_cost', '>', 0)->get();
                });
                $view->with('listTindakan', $listTindakan);
            }
        );

    }
}
