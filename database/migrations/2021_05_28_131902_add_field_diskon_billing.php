<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldDiskonBilling extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'log_tindakan', 
            function (Blueprint $table) {
                $table->float('diskon_laba_pr', 5, 2)->after('laba')->default(0);
                $table->float('diskon_laba_rp', 12, 0)->after('diskon_laba_pr')->default(0);
                $table->float('diskon_jasa_medis_pr', 5, 2)->after('jasa_medis')->default(0);
                $table->float('diskon_jasa_medis_rp', 8, 0)->after('diskon_jasa_medis_pr')->default(0);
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
            'log_tindakan', 
            function (Blueprint $table) {
                $table->dropColumn('diskon_laba_pr');
                $table->dropColumn('diskon_laba_rp');
                $table->dropColumn('diskon_jasa_medis_pr');
                $table->dropColumn('diskon_jasa_medis_rp');
            }
        );
    }
}
