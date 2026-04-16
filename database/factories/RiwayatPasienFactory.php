<?php

use App\RiwayatPasien;
use App\LogPendaftaran;
use Faker\Generator as Faker;

$factory->define(RiwayatPasien::class, function (Faker $faker) {
    $pendaftaran = factory(LogPendaftaran::class)->create();

    return [
        'log_pendaftaran_id'    => $pendaftaran->id,
        'unit_id'               => 1,
        'pasien_type'           => 'pasien',
        'pasien_id'             => $pendaftaran->pasien_id,
        'nomor_rm'              => $pendaftaran->nomor_rm,
        'log_type'              => 'Pendaftaran',
        'log_table'             => 'log_pendaftaran',
        'log_id'                => $pendaftaran->id,
        'log_status'            => 'Ready',
        'nomor_referensi'       => '',
        'datetime'              => now(),
        'total_cost'            => 0,
        'sort_riwayat_pasien'   => 0,
    ];
});
