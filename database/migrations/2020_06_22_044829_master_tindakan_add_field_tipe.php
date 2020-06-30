<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class MasterTindakanAddFieldTipe extends Migration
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
                $table->string('tipe', 50)->after('tindakan')->nullable()->comment('Tipe Teksnik Radiologi (Normal/CBT)');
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
                $table->dropColumn('tipe');
            }
        );
    }
}
