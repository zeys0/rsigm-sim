<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateLogOdontogramDetailTindakan extends Migration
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
                $table->string('kode_diagnosa')->after('diagnosa_id')->nullable();
                $table->string('diagnosa')->after('kode_diagnosa')->nullable();
                $table->string('kode_tindakan')->after('tindakan_id')->nullable();
                $table->string('tindakan')->after('kode_tindakan')->nullable();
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
                $table->dropColumn('kode_diagnosa');
                $table->dropColumn('diagnosa');
                $table->dropColumn('kode_tindakan');
                $table->dropColumn('tindakan');
            }
        );
    }
}
