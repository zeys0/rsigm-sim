<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddStatusPasien extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'log_pendaftaran',
            function (Blueprint $table) {
                $table->string('status_pasien')->default('pasien lama')->comment('pasien baru / pasien lama')->after('noKartu');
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
        // Schema::table(
        //     'log_pendaftaran',
        //     function (Blueprint $table) {
        //         $table->dropColumn('status_pasien');
        //     }
        // );
    }
}
