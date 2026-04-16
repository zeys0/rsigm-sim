<?php

use App\LogPendaftaran;
use App\Pasien;
use App\User;
use Faker\Generator as Faker;

$factory->define(LogPendaftaran::class, function (Faker $faker) {
    return [
        'nomor_pendaftaran' => 'PDFT-' . $faker->unique()->numerify('######'),
        'pasien_type'       => 'pasien',
        'tipe'              => 'UMUM',
        'pasien_id'         => factory(Pasien::class)->create()->id,
        'nomor_rm'          => 'RM' . $faker->numerify('######'),
        'datetime'          => now(),
        'user_id'           => factory(User::class)->create()->id,
        'instalasi_id'      => 2, // Rawat Jalan
        'unit_id'           => 1,
        'information'       => '[]',
        'status_pasien'     => 'Pasien Baru',
        'uuid_satusehat'    => null,
    ];
});
