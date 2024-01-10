<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddStatusAndRetriedToLogSatuSehat extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_satu_sehat', function (Blueprint $table) {
            $table->string('status')->after('tanggal_kunjungan')->default(null)->comment('null', 'success', 'skip')->nullable();
            $table->integer('retried')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('log_satu_sehat', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->dropColumn('retried');
        });
    }
}
