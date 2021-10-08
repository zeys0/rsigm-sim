<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddLogPeriodeIdColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'laporan_keuangan',
            function (Blueprint $table) {
                $table->bigInteger('log_periode_id')->unsigned()->after('id');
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
            'laporan_keuangan',
            function (Blueprint $table) {
                $table->dropColumn('log_periode_id');
            }
        );
    }
}
