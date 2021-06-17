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
        foreach ($results as $result) {
            // $kelurahan = DB::table('wilayah_kelurahan')->where('id', $result->kelurahan_id)->whereNotNull('kecamatan_id')->first();
            // if (!empty($kelurahan)) {
            //     $kecamatan = DB::table('wilayah_kecamatan')->where('id', $kelurahan->kecamatan_id)->first();
            //     $kota = DB::table('wilayah_kota')->where('id', $kecamatan->kota_id)->first();
            //     $provinsi = DB::table('wilayah_provinsi')->where('id', $kota->provinsi_id)->first();
                
            //     DB::table('pasien')
            //         ->where('id', $result->id)
            //         ->update(
            //             [
            //             "kecamatan_id" => $kecamatan->id,
            //             "kota_id" => $kota->id,
            //             "provinsi_id" => $provinsi->id,
            //             "kelurahan_nama" => $kelurahan->nama,
            //             "kecamatan_nama" => $kecamatan->nama,
            //             "kota_nama" => $kota->nama,
            //             "provinsi_nama" => $provinsi->nama,
            //             ]
            //         );
            // }
            DB::update(
                'update
                rsigm_new.pasien a 
                inner join rsigm_new.wilayah_kelurahan b on a.kelurahan_id = b.id
                inner join rsigm_new.wilayah_kecamatan c on substring(a.kelurahan_id, 1, 7) = c.id 
                inner join rsigm_new.wilayah_kota d on substring(a.kelurahan_id, 1, 4) = d.id 
                inner join rsigm_new.wilayah_provinsi e on substring(a.kelurahan_id, 1, 2) = e.id 
                set
                a.kelurahan_nama = b.nama,
                a.kecamatan_id = c.id,
                a.kecamatan_nama = c.nama,
                a.kota_id = d.id, 
                a.kota_nama = d.nama, 
                a.provinsi_id = e.id, 
                a.provinsi_nama = e.nama
                where a.id = '.$result->id);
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
