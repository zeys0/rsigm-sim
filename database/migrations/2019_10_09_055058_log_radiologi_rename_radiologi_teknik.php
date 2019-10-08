<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogRadiologiRenameRadiologiTeknik extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->table(
            'log_radiologi',
            function (Blueprint $table) {
                $table->renameColumn('radiologi_teknik_id', 'teknik_radiologi_id');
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
        Schema::connection('mysql')->table(
            'log_radiologi',
            function (Blueprint $table) {
                $table->renameColumn('teknik_radiologi_id', 'radiologi_teknik_id');
            }
        );
    }
}
