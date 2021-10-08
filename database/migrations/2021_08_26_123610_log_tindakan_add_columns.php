<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogTindakanAddColumns extends Migration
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
                $table->decimal('pph_pr', 5, 2)->after('diskon_jasa_medis_rp')->default(0);
                $table->decimal('pph_rp', 12, 0)->after('pph_pr')->default(0);
                $table->decimal('jumlah', 2, 0)->after('tarif_pembulatan')->default(1);
                $table->decimal('total_tarif', 12, 0)->after('jumlah')->default(0);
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
                $table->dropColumn('pph_pr');
                $table->dropColumn('pph_rp');
                $table->dropColumn('jumlah');
                $table->dropColumn('total_tarif');
            }
        );
    }
}
