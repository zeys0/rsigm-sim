<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogBahansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'log_bahan', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('log_type', 45)->comment('Informasi Type Transaksi');
                $table->string('log_table', 45)->comment('Informasi Tabel Relasi');
                $table->bigInteger('log_id')->unsigned()->comment('ID relasi sesuai log_table');
                $table->bigInteger('dokter_id')->unsigned(0);
                $table->string('kode_bahan', 50);
                $table->string('nama_bahan', 50);
                $table->decimal('harga_beli', 12, 0)->default(0);
                $table->decimal('harga_pokok', 14, 2)->default(0);
                $table->decimal('harga_jual', 12, 0)->default(0);
                $table->string('jumlah_bahan', 150)->nullable();
                $table->bigInteger('user_id')->unsigned();
                $table->timestamps();
                $table->softdeletes();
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
            'log_bahan',
            function (Blueprint $table) {
                $table->dropColumn('simbol_odontogram');
            }
        );
    }
}
