<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogIgdAddFieldFromType extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->table(
            'log_igd',
            function (Blueprint $table) {
                $table->text('form_type', 255)->after('igd_type');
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
            'log_igd',
            function (Blueprint $table) {
                $table->dropColumn('form_type');
            }
        );
    }
}
