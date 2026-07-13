<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterMasterObatAddRuteId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('master_obat', function (Blueprint $table) {
            if (!Schema::hasColumn('master_obat', 'rute_id')) {
                $table->bigInteger('rute_id')->unsigned()->nullable()->after('kategori_id');
                $table->foreign('rute_id')->references('id')->on('master_rute_pemberian')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
       Schema::table('master_obat', function (Blueprint $table) {
            if (Schema::hasColumn('master_obat', 'rute_id')) {
                $table->dropForeign(['rute_id']);
                $table->dropColumn('rute_id');
            }
        });
    }
}

