<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldSipOnUsers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'users',
            function (Blueprint $table) {
                $table->string('sip_nomor')->after('spesialis_id')->nullable();
                $table->date('sip_terbit')->after('sip_nomor')->nullable();
                $table->date('sip_expired')->after('sip_terbit')->nullable();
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
            'users',
            function (Blueprint $table) {
                $table->dropColumn('sip_nomor');
                $table->dropColumn('sip_terbit');
                $table->dropColumn('sip_expired');
            }
        );
    }
}
