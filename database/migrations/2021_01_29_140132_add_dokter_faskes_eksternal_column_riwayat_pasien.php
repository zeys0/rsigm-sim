<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddDokterFaskesEksternalColumnRiwayatPasien extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('riwayat_pasien', function (Blueprint $table) {
            $table->bigInteger('faskes_eksternal_id')->after('log_id')->nullable();
            $table->bigInteger('dokter_eksternal_id')->after('log_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('riwayat_pasien', function (Blueprint $table) {
            $table->dropColumn('dokter_eksternal_id');
            $table->dropColumn('faskes_eksternal_id');
        });
    }
}
