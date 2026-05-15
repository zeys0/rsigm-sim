<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNewFieldsToMasterObat  extends Migration
{
     /**
     * Run the migrations.
     *
     * @return void
     */

    public function up()
    {
        Schema::table('master_obat', function (Blueprint $table) {
            $table->string('kode_kfa', 200)->nullable()->after('sediaan_id');  
            $table->string('merek', 200)->nullable()->after('kode_kfa');
            $table->integer('dosis')->default(0)->after('merek'); // mg/ml untuk racikan
            $table->json('penjamin')->nullable()->after('dosis');
        });
    }

        /**
        * Reverse the migrations.
        *
        * @return void
        */

    public function down()
    {
        Schema::table('master_obat', function (Blueprint $table) {
            $table->dropColumn([
                'kode_kfa',
                'merek',
                'dosis',
                'penjamin'
            ]);
        });
    }
}