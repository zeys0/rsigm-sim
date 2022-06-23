<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogDepositAddSaldoColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'log_deposit',
            function (Blueprint $table) {
                $table->decimal('saldo', 12, 0)->after('deposit_out')->default(0);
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
            'log_deposit',
            function (Blueprint $table) {
                $table->dropColumn('saldo');
            }
        );
    }
}
