<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnsTableMasterTarif extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'master_tarif',
            function (Blueprint $table) {
                $table->decimal('jasmed_dokter_bedah', 12, 0)->after('jasa_medis')->default(0);
                $table->decimal('jasmed_dokter_anastesi', 12, 0)->after('jasmed_dokter_bedah')->default(0);
                $table->decimal('jasmed_perawat_anastesi', 12, 0)->after('jasmed_dokter_anastesi')->default(0);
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
            'master_tarif',
            function (Blueprint $table) {
                $table->dropColumn('jasmed_dokter_bedah');
                $table->dropColumn('jasmed_dokter_anastesi');
                $table->dropColumn('jasmed_perawat_anastesi');
            }
        );
    }
}
