<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTableLogPendaftaranModifyColumns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'log_pendaftaran',
            function (Blueprint $table) {
                $table->string('noSep')->nullable()->change();
                $table->string('noKartu')->nullable()->change();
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
            'log_pendaftaran',
            function (Blueprint $table) {
                $table->string('noSep')->change();
                $table->string('noKartu')->change();
            }
        );
    }
}
