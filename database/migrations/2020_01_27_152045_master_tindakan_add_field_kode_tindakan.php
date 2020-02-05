<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class MasterTindakanAddFieldKodeTindakan extends Migration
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
                $table->text('kode_tindakan', 12)->after('id');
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
        Schema::connection('mysql')->table(
            'master_tindakan',
            function (Blueprint $table) {
                $table->dropColumn('kode_tindakan');
            }
        );
    }
}
