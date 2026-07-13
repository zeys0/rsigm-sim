<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddMetodeRacikanToLogResepDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::table('log_resep_detail', function (Blueprint $table) {
            if (!Schema::hasColumn('log_resep_detail', 'metode_racikan')) {
                $table->string('metode_racikan', 100)
                      ->nullable()
                      ->after('keterangan')
                      ->comment('Metode pembuatan racikan, misal: kapsul, puyer, dll');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('log_resep_detail', function (Blueprint $table) {
            if (Schema::hasColumn('log_resep_detail', 'metode_racikan')) {
                $table->dropColumn('metode_racikan');
            }
        });
    }
}

