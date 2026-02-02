<?php


namespace App\Services;

use Carbon\Carbon;

use Yajra\DataTables\Facades\DataTables;
use Closure;

class DatatableService
{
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
                'tanggal_tindakan',
                function ($datum) {
                    return $datum->info['tanggal_tindakan'] ?? '-';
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
            ->addIndexColumn()
            ->make(true);
    }
}
