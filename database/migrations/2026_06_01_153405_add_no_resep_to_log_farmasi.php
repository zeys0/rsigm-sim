<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNoResepToLogFarmasi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_farmasi', function (Blueprint $table) {
            if (!Schema::hasColumn('log_farmasi', 'no_resep')) {
                $table->string('no_resep', 20)
                      ->nullable()
                      ->index()
                      ->after('log_resep_id');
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
        Schema::table('log_farmasi', function (Blueprint $table) {
            if (Schema::hasColumn('log_farmasi', 'no_resep')) {
                $table->dropIndex(['no_resep']);
                $table->dropColumn('no_resep');
            }
        });
    }
}
