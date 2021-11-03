<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateDataLogBilling extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // masih belum fix
        /**
         * DB::table('log_billing')->where('pembayaran_tunai', '=', 0)->where('pembayaran_status', '=', 'Done')
         * ->update([
         *     'pembayaran_tunai' => DB::raw('`pembayaran_bersih`'),
         *     'pembayaran_bersih' => DB::raw('`pembayaran_diskon`')
         * ]);
        */
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
