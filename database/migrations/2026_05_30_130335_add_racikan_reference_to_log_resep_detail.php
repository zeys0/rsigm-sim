<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddRacikanReferenceToLogResepDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_resep_detail', function (Blueprint $table) {
            if (!Schema::hasColumn('log_resep_detail', 'racikan_reference')) {
                $table->string('racikan_reference', 100)
                      ->nullable()
                      ->after('log_resep_id')
                      ->comment('Referensi racikan (null untuk obat tunggal)');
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
            if (Schema::hasColumn('log_resep_detail', 'racikan_reference')) {
                $table->dropColumn('racikan_reference');
            }
        });
    }
}
