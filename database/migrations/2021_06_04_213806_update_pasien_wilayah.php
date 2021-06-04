<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdatePasienWilayah extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $results = DB::table('pasien')->select('id', 'kelurahan_id')->get();
        $i = 1;
        foreach ($results as $result) {
            $kelurahan = DB::table('wilayah_kelurahan')->where('id', $result->kelurahan_id)->whereNotNull('kecamatan_id')->first(); // WilayahKelurahan::find($result->kelurahan_id);
            if (!empty($kelurahan)) {
                $kecamatan = DB::table('wilayah_kecamatan')->where('id', $kelurahan->kecamatan_id)->first(); // WilayahKecamatan::find($kelurahan->kecamatan_id);
                $kota = DB::table('wilayah_kota')->where('id', $kecamatan->kota_id)->first(); // WilayahKota::find($kecamatan->kota_id);
                $provinsi = DB::table('wilayah_provinsi')->where('id', $kota->provinsi_id)->first(); // WilayahProvinsi::find($kota->provinsi_id);
                
                DB::table('pasien')
                    ->where('id', $result->id)
                    ->update(
                        [
                        "kecamatan_id" => $kecamatan->id,
                        "kota_id" => $kota->id,
                        "provinsi_id" => $provinsi->id,
                        "kelurahan_nama" => $kelurahan->nama,
                        "kecamatan_nama" => $kecamatan->nama,
                        "kota_nama" => $kota->nama,
                        "provinsi_nama" => $provinsi->nama,
                        ]
                    );
            }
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
