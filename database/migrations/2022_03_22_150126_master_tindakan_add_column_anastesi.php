<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class MasterTindakanAddColumnAnastesi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'master_tindakan',
            function (Blueprint $table) {
                $table->boolean('anastesi')->after('simbol_odontogram')->default(0);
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
                $table->dropColumn('anastesi');
            }
        );
    }
}
