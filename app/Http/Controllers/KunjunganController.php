<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\LogPendaftaran;

use Datatables;
use Carbon\Carbon;

class KunjunganController extends Controller
{
    public function index()
    {
        $data['app'] = $this->app;
        return view('pages.kunjungan.laporan_kunjungan_hapus', $data);
    }

    public function data(Request $request)
    {
        $tanggalAwal = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggalAkhir = date('Y-m-d', strtotime($request->tanggal_akhir));
        $pasienType = $request->pasien_type;

        if ($pasienType != 'all') {
            $dataPendaftaranPasien = LogPendaftaran::whereDate('datetime', '>=', $tanggalAwal)
                ->whereDate('datetime','<=', $tanggalAkhir)
                ->where('pasien_type', $pasienType)
                ->with(['pasien', 'pasien_luar', 'master_instalasi']);
        } else {
            $dataPendaftaranPasien = LogPendaftaran::whereDate('datetime', '>=', $tanggalAwal)
                ->whereDate('datetime','<=', $tanggalAkhir)
                ->with(['pasien', 'pasien_luar', 'master_instalasi']);
        }

        return Datatables::of($dataPendaftaranPasien)
            ->addColumn(
                'created_at',
                function ($dataPendaftaranPasien) {
                    return Carbon::parse($dataPendaftaranPasien->created_at)->locale('id')->isoFormat('Do MMMM YYYY');
                }
            )
            ->addColumn(
                'namaPasien',
                function ($dataPendaftaranPasien) {
                    if ($dataPendaftaranPasien->pasien_type == 'pasien_luar') {
                        return (isset($dataPendaftaranPasien->pasien_luar->nama)) ? $dataPendaftaranPasien->pasien_luar->nama :  '';
                    } else {
                        return (isset($dataPendaftaranPasien->pasien->nama)) ? $dataPendaftaranPasien->pasien->nama :  '';
                    }
                }
            )
            ->addColumn(
                'instalasi',
                function ($dataPendaftaranPasien) {
                    $getRiwayatPasienList   = $dataPendaftaranPasien->riwayat_pasien;
                    $resultList             = '<b><u>' . $dataPendaftaranPasien->master_instalasi->nama . '</u></b><br>';
                    foreach ($getRiwayatPasienList as $riwayatPasienList) {
                        if ($riwayatPasienList->log_type <> 'Pendaftaran') {
                            if ($riwayatPasienList->log_status == 'Ready') {
                                $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->master_unit->unit . '<br>';
                            } else {
                                $resultList .= '<i class="fas fa-check-square" style="color: #0b690b;"></i> ' . $riwayatPasienList->master_unit->unit . '<br>';
                            }
                        }
                    }
                    return $resultList;
                }
            )
            ->addColumn(
                'action',
                function ($dataPendaftaranPasien) {
                    return  '<a class="btn btn-xs btn-round btn-danger btn-trig"
                                    data-id="'              . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? $dataPendaftaranPasien->pasien_luar->id : $dataPendaftaranPasien->pasien->id) . '"
                                    data-iddaftar= "'       . $dataPendaftaranPasien->id . '"
                                    data-nopendaftaran="'   . $dataPendaftaranPasien->nomor_pendaftaran . '"
                                    data-norm="'            . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? 'Pasien Luar' : $dataPendaftaranPasien->pasien->nomor_rm) . '"
                                    data-tglpendaftaran="'  . $dataPendaftaranPasien->created_at . '"
                                    data-tgllhr="'          . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? $dataPendaftaranPasien->pasien_luar->tanggal_lahir : $dataPendaftaranPasien->pasien->tanggal_lahir) . '"
                                    data-nama="'            . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? $dataPendaftaranPasien->pasien_luar->nama : $dataPendaftaranPasien->pasien->nama) . '"
                                    data-kelamin="'         . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? $dataPendaftaranPasien->pasien_luar->kelamin : $dataPendaftaranPasien->pasien->kelamin) . '"
                                    data-nikah="'           . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? '' : $dataPendaftaranPasien->pasien->status_pernikahan) . '"
                                    data-telp="'            . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? $dataPendaftaranPasien->pasien_luar->telepon : $dataPendaftaranPasien->pasien->telp) . '"
                                    data-alamat="'          . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? $dataPendaftaranPasien->pasien_luar->alamat : $dataPendaftaranPasien->pasien->alamat) . '"
                                    data-kelurahan="'       . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? '' : $dataPendaftaranPasien->pasien->kelurahan_nama) . '"
                                    data-kecamatan="'       . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? '' : $dataPendaftaranPasien->pasien->kecamatan_nama) . '"
                                    data-kota="'            . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? '' : $dataPendaftaranPasien->pasien->kota_nama) . '"
                                    data-provinsi="'        . (($dataPendaftaranPasien->pasien_type == 'pasien_luar')   ? '' : $dataPendaftaranPasien->pasien->provinsi_nama) . '"
                                    data-type="'            . $dataPendaftaranPasien->pasien_type . '"
                                    data-instalasi="'       . strtolower($dataPendaftaranPasien->master_instalasi->nama) . '"
                                    >
                    <i class="icon-trash"></i>
                </a>';
                }
            )
            ->addColumn(
                'nomor_rm',
                function ($dataPendaftaranPasien) {
                    return ($dataPendaftaranPasien->pasien_type == 'pasien_luar') ? 'Pasien Luar' : $dataPendaftaranPasien->pasien->nomor_rm;
                }
            )

            ->addIndexColumn()
            ->rawColumns(['action', 'instalasi'])
            ->make(true);
    }
}
