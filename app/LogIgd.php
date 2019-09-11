<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogIgd extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'log_igd';

    protected $fillable     = [
        'id',
        'log_pendaftaran_id',
        'igd_type',
        'datetime',
        'user_id',
        'dokter_id',
        'pasien_id',
        'keluhan_utama',
        'riwayat_penyakit_tidak_ada',
        'riwayat_penyakit_hipertensi',
        'riwayat_penyakit_jantung',
        'riwayat_penyakit_paruparu',
        'riwayat_penyakit_ginjal',
        'riwayat_penyakit_lainnya',
        'riwayat_penyakit_lainnya_desc',
        'pemeriksaan_umum_1_tensi',
        'pemeriksaan_umum_1_nadi',
        'pemeriksaan_umum_1_rr',
        'pemeriksaan_umum_1_suhu',
        'pemeriksaan_umum_2_tensi',
        'pemeriksaan_umum_2_nadi',
        'pemeriksaan_umum_2_rr',
        'pemeriksaan_umum_2_suhu',
        'pemeriksaan_umum_3_tensi',
        'pemeriksaan_umum_3_nadi',
        'pemeriksaan_umum_3_rr',
        'pemeriksaan_umum_3_suhu',
        'pemeriksaan_extra_oral_1_laserasih_fasial',
        'pemeriksaan_extra_oral_1_laserasih_pembengkakan',
        'pemeriksaan_extra_oral_1_laserasih_pendarahan',
        'pemeriksaan_extra_oral_1_laserasih_trimus',
        'pemeriksaan_extra_oral_2_laserasih_fasial',
        'pemeriksaan_extra_oral_2_laserasih_pembengkakan',
        'pemeriksaan_extra_oral_3_tak',
        'pemeriksaan_intra_oral_1_luxasi_gigi',
        'pemeriksaan_intra_oral_1_pupul_terbuka',
        'pemeriksaan_intra_oral_1_pendarahan',
        'pemeriksaan_intra_oral_1_trimus',
        'pemeriksaan_intra_oral_1_lainnya',
        'pemeriksaan_intra_oral_1_lainnya_desc',
        'pemeriksaan_intra_oral_2_luxasi_gigi',
        'pemeriksaan_intra_oral_2_pupil_terbuka',
        'pemeriksaan_intra_oral_2_pendarahan',
        'pemeriksaan_intra_oral_2_trauma',
        'pemeriksaan_intra_oral_2_lainnya',
        'pemeriksaan_intra_oral_2_lainnya_desc',
        'pemeriksaan_intra_oral_3_karies',
        'pemeriksaan_intra_oral_3_trauma',
        'pemeriksaan_intra_oral_3_pendarahan',
        'pemeriksaan_intra_oral_3_lainnya',
        'pemeriksaan_intra_oral_3_lainnya_desc',
        'skala_nyeri_terasa',
        'skala_nyeri_angka',
        'skala_nyeri_desc',
        'skala_nyeri_lokasi',
        'skala_nyeri_durasi',
        'skala_nyeri_frekuensi',
        'skala_psikologi_marah',
        'skala_psikologi_cemas',
        'skala_psikologi_gelisah',
        'skala_psikologi_takut',
        'skala_psikologi_tidak_masalah',
        'skala_psikologi_bunuh_diri',
        'skala_psikologi_depresi',
        'skala_psikologi_lainnya',
        'skala_psikologi_lainnya_desc',
        'resiko_jatuh',
        'resiko_jatuh_alergi',
        'resiko_jatuh_tinggi_badan',
        'resiko_jatuh_berat_badan',
        'status_lokalis_diagnosa',
        'status_lokalis_rencana_bekerja',
        'evaluasi_hasil',
        'status_igd'
    ];

    public function pasien()
    {
        return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    }

    public function dokter()
    {
        return $this->belongsTo('App\Karyawan', 'dokter_id', 'id');
    }
}
