<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class EditTableMasterPasien extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')
            ->table(
                'pasien', 
                function (Blueprint $table) {
                    $table->string('pekerjaan', 100)->nullable()->after('passport');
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
        Schema::connection('mysql')
            ->table(
                'pasien', 
                function (Blueprint $table) {
                    $table->dropColumn('pekerjaan');
                }
            );
    }
}
