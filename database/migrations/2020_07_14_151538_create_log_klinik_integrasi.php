<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogKlinikIntegrasi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('log_klinik_integrasi');

        Schema::create(
            'log_klinik_integrasi',
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('riwayat_id')->unsigned(); // dihapus
                $table->date('tanggal'); 
                $table->bigInteger('user_id')->unsigned();
                $table->bigInteger('mahasiswa_id')->unsigned()->nullable();
                $table->bigInteger('supervisor_id')->unsigned()->nullable();
                $table->bigInteger('pasien_id')->unsigned();
                $table->string('ok1', 50)->default('Ready');
                $table->date('tanggal_ok1')->nullable();
                $table->string('ok2', 50)->default('Ready');
                $table->date('tanggal_ok2')->nullable();
                $table->text('information')->nullable();
                $table->string('status', 50)->default('Ready');
                $table->timestamps();
                $table->softDeletes();

                $table->index('riwayat_id'); // dihapus
                $table->index('user_id');
                $table->index('mahasiswa_id');
                $table->index('supervisor_id');
                $table->index('pasien_id');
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
        Schema::dropIfExists('log_klinik_integrasi');
    }
}
