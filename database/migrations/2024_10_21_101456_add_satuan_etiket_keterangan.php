<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSatuanEtiketKeterangan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'log_farmasi_detail',
            function (Blueprint $table) {
                $table->bigInteger('satuan_id')->after('nama_obat')->nullable();
                $table->string('nama_satuan')->after('satuan_id')->nullable();
                $table->string('etiket')->after('harga_jual')->nullable();
                $table->string('keterangan')->after('etiket')->nullable();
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
            'log_farmasi_detail',
            function (Blueprint $table) {
                $table->dropColumn('satuan_id', 'nama_satuan', 'etiket', 'keterangan');
            }
        );
    }
}
