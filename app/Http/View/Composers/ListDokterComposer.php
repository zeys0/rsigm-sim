<?php


namespace App\Http\View\Composers;


use App\Repositories\KaryawanRepository;
use Illuminate\Support\Facades\View;

class ListDokterComposer
{
    protected $karyawanRepository;

    public function __construct(KaryawanRepository $karyawanRepository)
    {
        $this->karyawanRepository = $karyawanRepository;
    }

    public function compose(View $view)
    {
        $view->with('dokterList', $this->karyawanRepository->getAllDokter());
    }
}
