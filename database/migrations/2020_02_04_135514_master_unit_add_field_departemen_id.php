<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class MasterUnitAddFieldDepartemenId extends Migration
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
                $table->unsignedBigInteger('departemen_id')->default(1)->after('id');
                // $table->foreign('departemen_id')->references('id')->on('master_departemen')->onDelete('cascade')->onUpdate('cascade');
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
                $table->dropForeign(['departemen_id']);
                $table->dropColumn('departemen_id');
            }
        );
    }
}
