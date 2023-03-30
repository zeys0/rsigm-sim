<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnsPphLogTindakanKaryawan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'log_tindakan_karyawan',
            function (Blueprint $table) {
                $table->decimal('pph_pr', 5, 2)->after('jasa_medis_rp')->default(0.05);
                $table->decimal('pph_rp', 12, 0)->after('pph_pr')->default(0);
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
            'log_tindakan_karyawan',
            function (Blueprint $table) {
                $table->dropColumn('pph_pr');
                $table->dropColumn('pph_rp');
            }
        );
    }
}
