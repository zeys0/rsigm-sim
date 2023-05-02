<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class DeleteColumnMasterTindakanTable extends Migration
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
                $table->dropColumn('tindakan_khusus');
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
                $table->boolean('tindakan_khusus')->after('anastesi')->default(0);
            }
        );
    }
}
