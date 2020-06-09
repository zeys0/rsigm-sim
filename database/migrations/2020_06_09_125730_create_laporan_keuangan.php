<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLaporanKeuangan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'laporan_keuangan', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('log_pendaftaran_id');
                $table->string('log_type', 45);
                $table->string('log_table', 45);
                $table->bigInteger('log_id');
                $table->string('pasien_id', 45);
                $table->bigInteger('tindakan_id');
                $table->string('kode_tindakan', 45);
                $table->string('nama_tindakan', 255);
                $table->bigInteger('tarif_jenis_id');
                $table->string('nama_tarif_jenis', 50);
                $table->text('keterangan')->nullable();
                $table->decimal('fixed_cost', 12, 0)->default(0);
                $table->decimal('variable_cost', 12, 0)->default(0);
                $table->decimal('total_cost', 12, 0)->default(0);
                $table->decimal('laba', 12, 0)->default(0);
                $table->decimal('harga_jual', 12, 0)->default(0);
                $table->decimal('jasa_medis', 12, 0)->default(0);
                $table->decimal('tarif', 12, 0)->default(0);
                $table->string('tarif_pembulatan');
                $table->string('user_id');
                $table->string('status_tindakan');
                $table->timestamps();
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
        Schema::dropIfExists('laporan_keuangan');
    }
}
