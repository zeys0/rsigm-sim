<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use App\Pasien;
use App\MasterPasienLuar;

class PasienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        MasterPasienLuar::all()->each(function($pasienLuar) {
            $pasien = new Pasien;
            $pasien->pasien_type = 'pasien_luar';
            $pasien->nomor_rm = 'Pasien Luar';
            $pasien->nama = $pasienLuar->nama;
            $pasien->ktp = $pasienLuar->ktp;
            $pasien->kelamin = $pasienLuar->kelamin;
            $pasien->tanggal_lahir = $pasienLuar->tanggal_lahir;
            $pasien->alamat = $pasienLuar->alamat;
            $pasien->telp = $pasienLuar->telepon;
            $pasien->old_id = $pasienLuar->id;
            $pasien->save();
        });
    }
}