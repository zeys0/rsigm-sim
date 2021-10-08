<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class MasterUnitAddColumnRujukan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'master_unit', 
            function (Blueprint $table) {
                $table->string('rujukan', 5)->default('Aktif')->comment('Aktif/Tidak');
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
            'master_unit',
            function (Blueprint $table) {
                $table->dropColumn('rujukan');
            }
        );
    }
}
