<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTableLogBillingAddColumns extends Migration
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
                $table->decimal('total', 12, 2)->after('pembayaran_status')->default(0);
                $table->string('status', 50)->default('Ready')->after('total')->comment('Ready atau Done');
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
                $table->dropColumn('total');
                $table->dropColumn('status');
            }
        );
    }
}
