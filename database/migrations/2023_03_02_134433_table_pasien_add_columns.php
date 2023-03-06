<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class TablePasienAddColumns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'pasien',
            function (Blueprint $table) {
                $table->bigInteger('created_by')->after('provinsi_nama')->nullable()->default(null);
                $table->bigInteger('updated_by')->after('created_by')->nullable()->default(null);
                $table->bigInteger('deleted_by')->after('updated_by')->nullable()->default(null);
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
            'pasien',
            function (Blueprint $table) {
                $table->dropColumn('created_by');
                $table->dropColumn('updated_by');
                $table->dropColumn('deleted_by');
            }
        );
    }
}
