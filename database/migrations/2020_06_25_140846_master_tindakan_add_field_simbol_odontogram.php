<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class MasterTindakanAddFieldSimbolOdontogram extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->table(
            'master_tindakan',
            function (Blueprint $table) {
                $table->string('simbol_odontogram', 10)->nullable()->after('harga');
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
            'master_tindakan',
            function (Blueprint $table) {
                $table->dropColumn('simbol_odontogram');
            }
        );
    }
}
