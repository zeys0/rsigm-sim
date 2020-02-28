<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class MasterTeknikRadiologiAddFieldTarif extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'master_teknik_radiologi', 
            function (Blueprint $table) {
                $table->string('kode', 20)->nullable()->after('id');
                $table->decimal('tarif', 12, 0)->default(0)->after('tipe');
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
            'master_teknik_radiologi',
            function (Blueprint $table) {
                $table->dropColumn('kode');
                $table->dropColumn('tarif');
            }
        );
    }
}
