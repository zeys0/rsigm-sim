<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\LogPendaftaran;
use App\Pasien;
use App\MasterInstalasi;
use App\MasterUnit;
use App\PasienPekerjaan;
use App\PasienPendidikan;
use App\MasterTeknikRadiologi;
use Spipu\Html2Pdf\Html2Pdf;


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
        $pasien = Pasien::latest();
        return DataTables::of($pasien)
            ->addColumn('action', function ($pasien) {
<<<<<<< HEAD
                $button = "<div class='btn-group'>";
                $button .= '<a href="' . route('pasien.show', $pasien->id) . '" class="btn btn-success btn-xs"><i class="la flaticon-search-2"></i></a>';
                $button .= '<a href="' . route('pasien.edit', $pasien->id) . '" class="btn btn-warning btn-xs"><i class="icon-note"></i></a>';
                $button .= "</div>";
=======
                $button = '<a href="' . route('pasien.edit', $pasien->pasien->id) . '" class="btn btn-warning btn-xs"><i class="icon-note"></i></a>';
>>>>>>> 8289330b24dad9efc441f4fb1cdbaf2387625930
                return $button;
            })
            ->addIndexColumn()
            ->rawColumns(['action'])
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
        $pasien = Pasien::find($id);
        $pendidikan = PasienPendidikan::find($pasien->pendidikan_id);
        $pekerjaan = PasienPekerjaan::find($pasien->pekerjaan_id);
        return view('pages.pasien.showPasien', compact('pasien', 'pendidikan', 'pekerjaan'));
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

<<<<<<< HEAD
    public function cetakLabel(Request $request)
    {
        // QR Menggunakan nomor_pendaftaran dari log_pendaftaran terakhir (latest)
        $data['data']       = Pasien::find($request->id);
        $nomor_pendaftaran   = LogPendaftaran::where('log_pendaftaran.pasien_id', '=', $request->id)->orderBy('created_at', 'desc')->first();
        // dd($nomor_pendaftaran);
        // dd($data['data']);
        $data['data']->nomor_pendaftaran = $nomor_pendaftaran->nomor_pendaftaran;
        $data['dataDetail'] = json_decode($data['data']);
        // dd($data['dataDetail']);
        $content        = view('pages.pasien.cetak_label', $data)->render();
        $html2pdf       = new Html2Pdf('L', 'BUSINESS_CARD_ISO7810', 'en');
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }

    public function cetakKartu(Request $request)
    {
        $data['data']       = Pasien::find($request->id);
        // dd($data['data']);
        $data['dataDetail'] = json_decode($data['data']);
        // dd($data['dataDetail']->nama);
        $content        = view('pages.pasien.cetak_kartu', $data)->render();
        $html2pdf       = new Html2Pdf('L', 'BUSINESS_CARD_ISO7810', 'en');
        $html2pdf->writeHTML($content);
        $html2pdf->output();
=======
    public function updateAlergi(Request $request)
    {
        $pasien = Pasien::where('id', '=', $request->id)
        ->update([
            "alergi" => $request->alergi
        ]);

        if ($pasien) {
            return response()->json([
                'status' => true,
                'message' => 'Data Berhasil Diubah'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Data Gagal Diubah'
            ]);
        }
>>>>>>> 8289330b24dad9efc441f4fb1cdbaf2387625930
    }
}
