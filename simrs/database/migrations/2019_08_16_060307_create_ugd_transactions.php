<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUgdTransactions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::create('simrs.ugd_transaction', function (Blueprint $table) {
        $table->bigIncrements('id_ugd_transaction');
        $table->dateTime('date_ugd_transaction');
        $table->char('time_ugd_transaction', 10);
        $table->bigInteger('id_user');
        $table->bigInteger('id_doctor');
        $table->bigInteger('id_pasien');
        $table->longText('keluhan_utama');
        $table->boolean('riwayat_penyakit_tidak_ada');
        $table->boolean('riwayat_penyakit_hipertensi');
        $table->boolean('riwayat_penyakit_jantung');
        $table->boolean('riwayat_penyakit_paruparu');
        $table->boolean('riwayat_penyakit_ginjal');
        $table->boolean('riwayat_penyakit_lainnya');
        $table->char('riwayat_penyakit_lainnya_desc', 50);
        $table->integer('pemeriksaan_umum_1_tensi');
        $table->integer('pemeriksaan_umum_1_nadi');
        $table->integer('pemeriksaan_umum_1_rr');
        $table->integer('pemeriksaan_umum_1_suhu');
        $table->integer('pemeriksaan_umum_2_tensi');
        $table->integer('pemeriksaan_umum_2_nadi');
        $table->integer('pemeriksaan_umum_2_rr');
        $table->integer('pemeriksaan_umum_2_suhu');
        $table->integer('pemeriksaan_umum_3_tensi');
        $table->integer('pemeriksaan_umum_3_nadi');
        $table->integer('pemeriksaan_umum_3_rr');
        $table->integer('pemeriksaan_umum_3_suhu');
        $table->boolean('pemeriksaan_extra_oral_1_laserasih_fasial');
        $table->boolean('pemeriksaan_extra_oral_1_laserasih_pembengkakan');
        $table->boolean('pemeriksaan_extra_oral_1_laserasih_pendarahan');
        $table->boolean('pemeriksaan_extra_oral_1_laserasih_trimus');
        $table->boolean('pemeriksaan_extra_oral_2_laserasih_fasial');
        $table->boolean('pemeriksaan_extra_oral_2_laserasih_pembengkakan');
        $table->boolean('pemeriksaan_extra_oral_3_tak');
        $table->boolean('pemeriksaan_intra_oral_1_luxasi_gigi');
        $table->boolean('pemeriksaan_intra_oral_1_pupul_terbuka');
        $table->boolean('pemeriksaan_intra_oral_1_pendarahan');
        $table->boolean('pemeriksaan_intra_oral_1_trimus');
        $table->boolean('pemeriksaan_intra_oral_1_lainnya');
        $table->char('pemeriksaan_intra_oral_1_lainnya_desc', 50);
        $table->boolean('pemeriksaan_intra_oral_2_luxasi_gigi');
        $table->boolean('pemeriksaan_intra_oral_2_pupil_terbuka');
        $table->boolean('pemeriksaan_intra_oral_2_pendarahan');
        $table->boolean('pemeriksaan_intra_oral_2_trauma');
        $table->boolean('pemeriksaan_intra_oral_2_lainnya');
        $table->char('pemeriksaan_intra_oral_2_lainnya_desc', 50);
        $table->boolean('pemeriksaan_intra_oral_3_karies');
        $table->boolean('pemeriksaan_intra_oral_3_trauma');
        $table->boolean('pemeriksaan_intra_oral_3_trauma');
        $table->boolean('pemeriksaan_intra_oral_2_lainnya');
        $table->char('pemeriksaan_intra_oral_2_lainnya_desc', 50);
        $table->timestamps();
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::dropIfExists('simrs.ugd_transactions');
    }
}
