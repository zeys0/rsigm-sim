<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RiwayatPasienAddSortRiwayatPasien extends Migration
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
                $table->decimal('sort_riwayat_pasien', 12, 0)->default(0);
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
                $table->dropColumn('sort_riwayat_pasien');
            }
        );
    }
}
