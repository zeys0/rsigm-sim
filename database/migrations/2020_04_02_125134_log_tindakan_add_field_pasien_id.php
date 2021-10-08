<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogTindakanAddFieldPasienId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'log_tindakan', 
            function (Blueprint $table) {
                $table->bigInteger('pasien_id')->nullable()->after('log_id');
                $table->index('pasien_id');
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
            'log_tindakan',
            function (Blueprint $table) {
                $table->dropColumn('pasien_id');
            }
        );
    }
}
