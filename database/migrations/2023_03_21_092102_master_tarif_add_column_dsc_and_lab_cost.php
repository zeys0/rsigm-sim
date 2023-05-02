<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class MasterTarifAddColumnDscAndLabCost extends Migration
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
                $table->decimal('dsc_cost', 12, 0)->after('variable_cost')->default(0);
                $table->decimal('lab_cost', 12, 0)->after('dsc_cost')->default(0);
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
                $table->dropColumn('dsc_cost');
                $table->dropColumn('lab_cost');
            }
        );
    }
}
