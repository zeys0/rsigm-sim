<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RiwayatPasienAddFieldTotalCost extends Migration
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
                $table->decimal('total_cost', 12, 0)->default(0)->after('datetime');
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
                $table->dropColumn('total_cost');
            }
        );
    }
}
