<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateTableUsersAddKodedokterBpjs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'users',
            function (Blueprint $table) {
                $table->string('kode_dokter_bpjs')->after('kelompok_mahasiswa_id')->nullable();
                $table->string('nama_dokter_bpjs')->after('kode_dokter_bpjs')->nullable();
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
        Schema::table(
            'users',
            function (Blueprint $table) {
                $table->dropColumn('kode_dokter_bpjs');
                $table->dropColumn('nama_dokter_bpjs');
            }
        );
    }
}
