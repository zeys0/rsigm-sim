<?php


namespace App\Services;

use Carbon\Carbon;

use Yajra\DataTables\Facades\DataTables;
use App\Repositories\KaryawanRepository;
use Closure;

class DatatableService
{
    protected $karyawanRepository;

    public function __construct(KaryawanRepository $karyawanRepository)
    {
        $this->karyawanRepository = $karyawanRepository;
    }

    /**
     * @param  $data
     * @param  Closure $urlClosure
     * @return mixed
     */
    public function logTransaction($data, Closure $urlClosure)
    {
        $datatable = Datatables::of($data);

        return $datatable
            ->addColumn(
                'created_at',
                function ($datum) {
                    return Carbon::parse($datum->created_at)->locale('id')->isoFormat('Do MMMM YYYY');
                }
            )
            ->addColumn(
                'action',
                function ($datum) use ($urlClosure) {
                    return  '<a href="'.$urlClosure($datum).'" class="btn btn-xs btn-round btn-success">
                            <i class="la flaticon-search-2"></i>
                        </a>';
                }
            )
            ->addColumn(
                'dokter',
                function ($datum) {
                    if ($datum->dokter==null) {
                        return "-";
                    } else {
                        return optional($datum->dokter)->name;
                    }
                }
            )
            ->addColumn(
                'jam_mulai',
                function ($datum) {
                    return $datum->info['lp_jam_mulai'] ?? '-';
                }
            )
            ->addColumn(
                'ruang_operasi',
                function ($datum) {
                    return $datum->info['lp_ruang_tindakan'] ?? '-';
                }
            )
            ->addColumn(
                'dokter_bedah',
                function ($datum) {
                    $dokter_bedah = $this->karyawanRepository->getNakesNameByID($datum->info['dokter_id'] ?? 0);
                    return $dokter_bedah;
                }
            )
            ->addColumn(
                'dokter_anestesi',
                function ($datum) {
                    $dokter_anestesi = $this->karyawanRepository->getNakesNameByID($datum->info['lp_dokter_anestesi'] ?? 0);
                    return $dokter_anestesi;
                }
            )
            ->addColumn(
                'diagnosa',
                function ($datum) {
                    return $datum->info['lp_diagnosa_pre_operasi'] ?? '-';
                }
            )
            ->addColumn(
                'rencana_tindakan',
                function ($datum) {
                    return $datum->info['lp_rencana_tindakan_operasi'] ?? '-';
                }
            )
            ->addColumn(
                'apb_diagnosa_pre_operasi',
                function ($datum) {
                    return $datum->info['apb_diagnosa_pre_operasi'] ?? '-';
                }
            )
            ->addColumn(
                'apb_rencana_tindakan_operasi',
                function ($datum) {
                    return $datum->info['apb_rencana_tindakan_operasi'] ?? '-';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }
}
