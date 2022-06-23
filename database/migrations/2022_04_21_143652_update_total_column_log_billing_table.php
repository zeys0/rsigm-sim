<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateTotalColumnLogBillingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'log_billing',
            function (Blueprint $table) {
                $table->renameColumn('total', 'total_bayar');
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
            'log_billing',
            function (Blueprint $table) {
                $table->renameColumn('total_bayar', 'total');
            }
        );
    }
}
