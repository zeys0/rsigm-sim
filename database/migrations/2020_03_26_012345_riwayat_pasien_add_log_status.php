<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RiwayatPasienAddLogStatus extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'riwayat_pasien', 
            function (Blueprint $table) {
                $table->string('log_status', 5)->after('log_id')->default('Ready')->comment('Ready/Done => Mengacu pada log masing-masing');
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
            'riwayat_pasien',
            function (Blueprint $table) {
                $table->dropColumn('log_status');
            }
        );
    }
}
