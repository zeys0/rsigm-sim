<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddDokterFaskesEksternalColumnPendaftaran extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_pendaftaran', function (Blueprint $table) {
            $table->bigInteger('faskes_eksternal_id')->after('unit_id')->nullable();
            $table->bigInteger('dokter_eksternal_id')->after('unit_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('log_pendaftaran', function (Blueprint $table) {
            $table->dropColumn('dokter_eksternal_id');
            $table->dropColumn('faskes_eksternal_id');
        });
    }
}
