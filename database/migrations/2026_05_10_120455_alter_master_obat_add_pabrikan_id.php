<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterMasterObatAddPabrikanId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('master_obat', function (Blueprint $table) {
            if (!Schema::hasColumn('master_obat', 'pabrikan_id')) {
                $table->bigInteger('pabrikan_id')->unsigned()->nullable()->after('kategori_id');
                $table->foreign('pabrikan_id')->references('id')->on('master_pabrikan')->onDelete('set null');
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
            if (Schema::hasColumn('master_obat', 'pabrikan_id')) {
                $table->dropForeign(['pabrikan_id']);
                $table->dropColumn('pabrikan_id');
            }
        });
    }
}

