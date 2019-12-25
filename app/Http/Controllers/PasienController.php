<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Pasien;
use App\LogPendaftaran;
use App\MasterInstalasi;
use App\MasterUnit;
use App\PasienPekerjaan;
use App\PasienPendidikan;
use App\MasterTeknikRadiologi;
use App\WilayahProvinsi;
use App\WilayahKota;
use App\WilayahKecamatan;
use App\WilayahKelurahan;


class PasienController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['app'] = $this->app;
        return view('pages.pasien.list_pasien', $data);
    }

    public function dataListPasien(Request $request)
    {
        $pasien = LogPendaftaran::with('pasien')->with('master_instalasi');
        return DataTables::of($pasien)
            ->addColumn('action', function ($pasien) {
                $button = '<a href="' . route('pasien.edit', $pasien->pasien->id) . '" class="btn btn-success btn-sm">Sunting</a>';
                return $button;
            })
            ->addColumn(
                'instalasi',
                function ($pasien) {
                    $getRiwayatPasienList   = $pasien->riwayat_pasien;
                    $resultList             = '<b><u>' . $pasien->master_instalasi->nama . '</u></b><br>';
                    foreach ($getRiwayatPasienList as $riwayatPasienList) {
                        if ($riwayatPasienList->log_type != 'Pendaftaran') {
                            $resultList     .= $riwayatPasienList->log_type . '<br>';
                        }
                    }

                    return $resultList;
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action', 'instalasi'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $pasien = Pasien::find($id);
        $instalasi = MasterInstalasi::get();
        $unit = MasterUnit::where('deleted_at', '=', null)->get();
        $teknikRadiologiList = MasterTeknikRadiologi::get();
        $pendidikanList = PasienPendidikan::get();
        $pekerjaanList = PasienPekerjaan::get();
        return view('pages.pasien.editPasien', compact('instalasi', 'unit', 'teknikRadiologiList', 'pendidikanList', 'pekerjaanList', 'pasien'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $pasien = Pasien::find($id);

        if ($request->kelurahan_id == null) {
            $kelurahan_id = $pasien->kelurahan_id;
        } else {
            $kelurahan_id = $request->kelurahan_id;
        }

        $pasien->pendidikan_id = $request->pendidikan_id;
        $pasien->pekerjaan_id = $request->pekerjaan_id;
        $pasien->nomor_rm = $pasien->nomor_rm;
        $pasien->ktp = $pasien->ktp;
        $pasien->sim = $pasien->sim;
        $pasien->passport = $pasien->passport;
        $pasien->kelurahan_id = $kelurahan_id;
        $pasien->nama = $request->nama;
        $pasien->alamat = $request->alamat;
        $pasien->agama = $request->agama;
        $pasien->golongan_darah = $request->golongan_darah;
        $pasien->tanggal_lahir = date('Y-m-d', strtotime($request->tanggal_lahir));
        $pasien->kelamin = $request->kelamin;
        $pasien->status_pernikahan = $request->status_pernikahan;
        $pasien->telp = $request->telp;
        $pasien->pekerjaan = $request->pekerjaan;
        $pasien->alergi = $request->alergi;
        $pasien->updated_at = now();
        $save = $pasien->save();

        if ($save) {
            return redirect()->route('pasien.index')->with('success', 'Data Berhasil disimpan');
        } else {
            return redirect()->route('pasien.index')->with('failed', 'Data Gagal disimpan');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
