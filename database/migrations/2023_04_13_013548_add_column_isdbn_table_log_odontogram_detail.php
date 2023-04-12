<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnIsdbnTableLogOdontogramDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'log_odontogram_detail',
            function (Blueprint $table) {
                $table->boolean('is_dbn')->after('simbol_odontogram')->nullable();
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
            'log_odontogram_detail',
            function (Blueprint $table) {
                $table->dropColumn('is_dbn');
            }
        );
    }
}
