<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterMasterObatAddGolonganId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('master_obat', function (Blueprint $table) {
            if (!Schema::hasColumn('master_obat', 'golongan_id')) {
                $table->bigInteger('golongan_id')->unsigned()->nullable()->after('kategori_id');
                $table->foreign('golongan_id')->references('id')->on('master_golongan_obat')->onDelete('set null');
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
            if (Schema::hasColumn('master_obat', 'golongan_id')) {
                $table->dropForeign(['golongan_id']);
                $table->dropColumn('golongan_id');
            }
        });
    }
}

