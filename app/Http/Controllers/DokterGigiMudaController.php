<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DokterGigiMudaController extends Controller
{
    /**
     * Halaman index dgm
     * 
     * @return view
     */
    public function index()
    {
        return view('pages.dgm.index_dgm');
    }

    /**
     * Halaman profil dgm
     * 
     * @return view
     */
    public function profil()
    {
        return view('pages.dgm.profil_dgm');
    }

    /**
     * Halaman history transaksi dgm
     * 
     * @return view
     */
    public function riwayatTransaksi()
    {
        return view('pages.dgm.riwayat_transaksi_dgm');
    }

    /**
     * Halaman data pasien dgm
     * 
     * @return view
     */
    public function dataPasien()
    {
        return view('pages.dgm.data_pasien_dgm');
    }
}
