<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RenameColumnSaldoTableLogDeposit extends Migration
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
                $table->renameColumn('saldo', 'sisa_saldo');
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
                $table->renameColumn('sisa_saldo', 'saldo');
            }
        );
    }
}
