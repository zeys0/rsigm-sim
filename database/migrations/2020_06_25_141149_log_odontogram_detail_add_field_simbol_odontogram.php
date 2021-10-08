<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogOdontogramDetailAddFieldSimbolOdontogram extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->table(
            'log_odontogram_detail',
            function (Blueprint $table) {
                $table->string('simbol_odontogram', 10)->nullable()->after('keterangan_odontogram_detail');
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
                $table->dropColumn('simbol_odontogram');
            }
        );
    }
}
