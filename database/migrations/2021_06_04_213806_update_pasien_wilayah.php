<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\WilayahProvinsi;
use App\WilayahKota;
use App\WilayahKecamatan;
use App\WilayahKelurahan;

class UpdatePasienWilayah extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $results = DB::table('pasien')->select('id','kelurahan_id')->get();
        $i = 1;
        foreach ($results as $result){
            // $id_kecamatan = substr($result->kelurahan_id, 0, 7);
            // $id_kota = substr($id_kecamatan, 0, 4);
            // $id_provinsi = substr($id_kota, 0, 2);
            // $kelurahan = DB::table('wilayah_kelurahan')->select('nama')->where('id', $result->kelurahan_id)->get();
            // $kecamatan = DB::table('wilayah_kecamatan')->select('nama')->where('id', $id_kecamatan)->get();
            // $kota      = DB::table('wilayah_kota')->select('nama')->where('id', $id_kota)->get();
            // $provinsi  = DB::table('wilayah_provinsi')->select('nama')->where('id', $id_provinsi)->get();

            $kelurahan = WilayahKelurahan::find($result->kelurahan_id);
            if(!empty($kelurahan))
            {
                $kecamatan = WilayahKecamatan::find($kelurahan->kecamatan_id);
                $kota = WilayahKota::find($kecamatan->kota_id);
                $provinsi = WilayahProvinsi::find($kota->provinsi_id);
            }

            DB::table('pasien')
                ->where('id', $result->id)
                ->whereNotNull('kecamatan_id')
                ->update([
                    "kecamatan_id" => $kecamatan ? $kecamatan->id : null,
                    "kota_id" => $provinsi ? $kota->id : null,
                    "provinsi_id" => $provinsi ? $provinsi->id : null,
                    "kelurahan_nama" => $kelurahan ? $kelurahan->nama : null,
                    "kecamatan_nama" => $kecamatan ? $kecamatan->nama : null,
                    "kota_nama" => $kota ? $kota->nama : null,
                    "provinsi_nama" => $provinsi ? $provinsi->nama : null,
            ]);
            $i++;
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
