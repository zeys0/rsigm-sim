<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogOdontogramAddFieldFormId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'log_odontogram',
            function (Blueprint $table) {
                $table->string('form_id')->after('keterangan')->nullable();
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
            'log_odontogram',
            function (Blueprint $table) {
                $table->dropColumn('form_id');
            }
        );
    }
}
