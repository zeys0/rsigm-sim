<?php

use App\Pasien;
use Faker\Generator as Faker;

$factory->define(Pasien::class, function (Faker $faker) {
    return [
        'nomor_rm'          => 'RM' . $faker->unique()->numerify('######'),
        'nama'              => $faker->name,
        'alamat'            => $faker->address,
        'agama'             => 'Islam',
        'golongan_darah'    => 'O',
        'tanggal_lahir'     => $faker->date('Y-m-d', '-20 years'),
        'kelamin'           => 'L',
        'status_pernikahan' => 'Belum Menikah',
        'ktp'               => $faker->unique()->numerify('################'),
        'sim'               => '',
        'passport'          => '',
        'telp'              => $faker->numerify('08##########'),
        'alergi'            => '-',
        'pasien_type'       => 'pasien',
    ];
});
