<?php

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
        // DB::update(
        //     "UPDATE pasien a
        //         INNER JOIN wilayah_kelurahan b ON a.kelurahan_id = b.id
        //     SET
        //         a.kelurahan_nama = b.nama,
        //         a.kecamatan_id = b.kecamatan_id
        //     WHERE a.kecamatan_id IS NULL;"
        // );

        // DB::update(
        //     "UPDATE pasien a
        //         INNER JOIN wilayah_kecamatan b ON a.kecamatan_id = b.id
        //     SET
        //         a.kecamatan_nama = b.nama,
        //         a.kota_id = b.kota_id
        //     WHERE a.kota_id IS NULL;"
        // );

        // DB::update(
        //     "UPDATE pasien a
        //         INNER JOIN wilayah_kota b ON a.kota_id = b.id
        //     SET
        //         a.kota_nama = b.nama,
        //         a.provinsi_id = b.provinsi_id
        //     WHERE a.provinsi_id IS NULL;"
        // );

        // DB::update(
        //     "UPDATE pasien a
        //         INNER JOIN wilayah_provinsi b ON a.provinsi_id = b.id
        //     SET
        //         a.provinsi_nama = b.nama
        //     WHERE a.provinsi_nama IS NULL;"
        // );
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
