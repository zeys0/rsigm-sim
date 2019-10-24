<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogIgdRenameStatusIgd extends Migration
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
                $table->renameColumn('status_igd', 'status');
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
                $table->renameColumn('status', 'status_igd');
            }
        );
    }
}
