<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RevisiFieldIgd extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->table(
            'log_igd',
            function (Blueprint $table) {
                $table->dropColumn('riwayat_penyakit_tidak_ada');
                $table->dropColumn('riwayat_penyakit_hipertensi');
                $table->dropColumn('riwayat_penyakit_jantung');
                $table->dropColumn('riwayat_penyakit_paruparu');
                $table->dropColumn('riwayat_penyakit_ginjal');
                $table->dropColumn('riwayat_penyakit_lainnya');
                $table->dropColumn('riwayat_penyakit_lainnya_desc');
                $table->dropColumn('pemeriksaan_umum_1_tensi');
                $table->dropColumn('pemeriksaan_umum_1_nadi');
                $table->dropColumn('pemeriksaan_umum_1_rr');
                $table->dropColumn('pemeriksaan_umum_1_suhu');
                $table->dropColumn('pemeriksaan_umum_2_tensi');
                $table->dropColumn('pemeriksaan_umum_2_nadi');
                $table->dropColumn('pemeriksaan_umum_2_rr');
                $table->dropColumn('pemeriksaan_umum_2_suhu');
                $table->dropColumn('pemeriksaan_umum_3_tensi');
                $table->dropColumn('pemeriksaan_umum_3_nadi');
                $table->dropColumn('pemeriksaan_umum_3_rr');
                $table->dropColumn('pemeriksaan_umum_3_suhu');
                $table->dropColumn('pemeriksaan_extra_oral_1_laserasih_fasial');
                $table->dropColumn('pemeriksaan_extra_oral_1_laserasih_pembengkakan');
                $table->dropColumn('pemeriksaan_extra_oral_1_laserasih_pendarahan');
                $table->dropColumn('pemeriksaan_extra_oral_1_laserasih_trimus');
                $table->dropColumn('pemeriksaan_extra_oral_2_laserasih_fasial');
                $table->dropColumn('pemeriksaan_extra_oral_2_laserasih_pembengkakan');
                $table->dropColumn('pemeriksaan_extra_oral_3_tak');
                $table->dropColumn('pemeriksaan_intra_oral_1_luxasi_gigi');
                $table->dropColumn('pemeriksaan_intra_oral_1_pupul_terbuka');
                $table->dropColumn('pemeriksaan_intra_oral_1_pendarahan');
                $table->dropColumn('pemeriksaan_intra_oral_1_trimus');
                $table->dropColumn('pemeriksaan_intra_oral_1_lainnya');
                $table->dropColumn('pemeriksaan_intra_oral_1_lainnya_desc');
                $table->dropColumn('pemeriksaan_intra_oral_2_luxasi_gigi');
                $table->dropColumn('pemeriksaan_intra_oral_2_pupil_terbuka');
                $table->dropColumn('pemeriksaan_intra_oral_2_pendarahan');
                $table->dropColumn('pemeriksaan_intra_oral_2_trauma');
                $table->dropColumn('pemeriksaan_intra_oral_2_lainnya');
                $table->dropColumn('pemeriksaan_intra_oral_2_lainnya_desc');
                $table->dropColumn('pemeriksaan_intra_oral_3_karies');
                $table->dropColumn('pemeriksaan_intra_oral_3_trauma');
                $table->dropColumn('pemeriksaan_intra_oral_3_pendarahan');
                $table->dropColumn('pemeriksaan_intra_oral_3_lainnya');
                $table->dropColumn('pemeriksaan_intra_oral_3_lainnya_desc');
                $table->dropColumn('skala_nyeri_terasa');
                $table->dropColumn('skala_nyeri_angka');
                $table->dropColumn('skala_nyeri_desc');
                $table->dropColumn('skala_nyeri_lokasi');
                $table->dropColumn('skala_nyeri_durasi');
                $table->dropColumn('skala_nyeri_frekuensi');
                $table->dropColumn('skala_psikologi_marah');
                $table->dropColumn('skala_psikologi_cemas');
                $table->dropColumn('skala_psikologi_gelisah');
                $table->dropColumn('skala_psikologi_takut');
                $table->dropColumn('skala_psikologi_tidak_masalah');
                $table->dropColumn('skala_psikologi_bunuh_diri');
                $table->dropColumn('skala_psikologi_depresi');
                $table->dropColumn('skala_psikologi_lainnya');
                $table->dropColumn('skala_psikologi_lainnya_desc');
                $table->dropColumn('resiko_jatuh');
                $table->dropColumn('resiko_jatuh_alergi');
                $table->dropColumn('resiko_jatuh_tinggi_badan');
                $table->dropColumn('resiko_jatuh_berat_badan');
                $table->dropColumn('status_lokalis_diagnosa');
                $table->dropColumn('status_lokalis_rencana_bekerja');
                $table->renameColumn('evaluasi_hasil', 'information');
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
            'log_igd', 
            function (Blueprint $table) {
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
                $table->boolean('pemeriksaan_intra_oral_3_pendarahan');
                $table->boolean('pemeriksaan_intra_oral_3_lainnya');
                $table->char('pemeriksaan_intra_oral_3_lainnya_desc', 50);
                $table->boolean('skala_nyeri_terasa');
                $table->integer('skala_nyeri_angka');
                $table->char('skala_nyeri_desc', 20);
                $table->char('skala_nyeri_lokasi', 20);
                $table->char('skala_nyeri_durasi', 20);
                $table->char('skala_nyeri_frekuensi', 20);
                $table->boolean('skala_psikologi_marah');
                $table->boolean('skala_psikologi_cemas');
                $table->boolean('skala_psikologi_gelisah');
                $table->boolean('skala_psikologi_takut');
                $table->boolean('skala_psikologi_tidak_masalah');
                $table->boolean('skala_psikologi_bunuh_diri');
                $table->boolean('skala_psikologi_depresi');
                $table->boolean('skala_psikologi_lainnya');
                $table->char('skala_psikologi_lainnya_desc', 50);
                $table->char('resiko_jatuh', 20);
                $table->longText('resiko_jatuh_alergi');
                $table->integer('resiko_jatuh_tinggi_badan');
                $table->integer('resiko_jatuh_berat_badan');
                $table->longText('status_lokalis_diagnosa');
                $table->longText('status_lokalis_rencana_bekerja');
                $table->renameColumn('information', 'evaluasi_hasil');
            }
        );
    }
}
