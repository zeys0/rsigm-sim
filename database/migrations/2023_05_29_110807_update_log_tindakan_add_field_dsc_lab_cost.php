<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateLogTindakanAddFieldDscLabCost extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'log_tindakan',
            function (Blueprint $table) {
                $table->decimal('dsc_cost', 12, 0)->after('variable_cost')->default(0);
                $table->decimal('lab_cost', 12, 0)->after('harga_jual')->default(0);
                $table->boolean('anestesi')->after('total_tarif')->default(false);
                $table->boolean('tindakan_lab')->after('anestesi')->default(false);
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
            'log_tindakan',
            function (Blueprint $table) {
                $table->dropColumn('dsc_cost');
                $table->dropColumn('lab_cost');
                $table->dropColumn('anestesi');
                $table->dropColumn('tindakan_lab');
            }
        );
    }
}
