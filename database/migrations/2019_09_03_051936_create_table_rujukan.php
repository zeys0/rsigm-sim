<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableRujukan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'rujukan',
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('riwayat_origin_id')->unsigned();
                $table->bigInteger('riwayat_destination_id')->unsigned()->nullable();
                $table->bigInteger('unit_id')->unsigned();
                $table->bigInteger('dokter_id')->unsigned()->nullable();
                $table->bigInteger('radiologi_teknik_id')->unsigned();
                $table->string('description')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('riwayat_origin_id')->references('id')->on('riwayat_pasien');
                $table->foreign('riwayat_destination_id')->references('id')->on('riwayat_pasien');
                $table->foreign('unit_id')->references('id')->on('master_unit');
                $table->foreign('dokter_id')->references('id')->on('karyawan');
                $table->foreign('radiologi_teknik_id')->references('id')->on('master_radiologi_teknik');
            }
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rujukan');
    }
}
