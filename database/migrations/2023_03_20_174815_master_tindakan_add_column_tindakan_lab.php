<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class MasterTindakanAddColumnTindakanLab extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'master_tindakan',
            function (Blueprint $table) {
                $table->boolean('tindakan_lab')->after('anastesi')->default(0);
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
            'master_tindakan',
            function (Blueprint $table) {
                $table->dropColumn('tindakan_lab');
            }
        );
    }
}
