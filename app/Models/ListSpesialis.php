<?php

namespace App\Models;

class ListSpesialis
{
    public const DATA = [
        'spesialis/poli-umum' => [
            'unit_id' => 3,
            'title' => 'Spesialis Poli Umum',
            'url' => '/spesialis/poli-umum/list-antrian',
            'columns' => ['Tipe','Dokter'],
            'datas' => ['tipe','dokter']
        ],
        'spesialis/poli-prosto' => [
            'unit_id' => 9,
            'title' => 'Laporan Poli Prosto',
            'url' => '/spesialis/poli-prosto/list-antrian',
            'columns' => ['Tipe','Dokter'],
            'datas' => ['tipe','dokter']
        ],
        'spesialis/poli-konservasi' => [
            'title' => 'Spesialis Poli Konservasi',
            'unit_id' => 10,
            'url' => '/spesialis/poli-konservasi/list-antrian',
            'columns' => ['Tipe','Dokter'],
            'datas' => ['tipe','dokter']
        ],
        'spesialis/poli-orto' => [
            'title' => 'Spesialis Poli Orto',
            'unit_id' => 11,
            'url' => '/spesialis/poli-orto/list-antrian',
            'columns' => ['Tipe','Dokter'],
            'datas' => ['tipe','dokter']
        ],
        'spesialis/poli-perio' => [
            'unit_id' => 12,
            'title' => 'Laporan Poli Perio',
            'url' => '/spesialis/poli-perio/list-antrian',
            'columns' => ['Tipe','Dokter'],
            'datas' => ['tipe','dokter']
        ],
        'spesialis/poli-bedah-mulut' => [
            'unit_id' => 13,
            'title' => 'Spesialis Bedah Mulut',
            'url' => '/spesialis/poli-bedah-mulut/list-antrian',
            'columns' => ['Tipe','Dokter'],
            'datas' => ['tipe','dokter']
        ],
        'spesialis/poli-anak' => [
            'unit_id' => 14,
            'title' => 'Spesialis Poli Anak',
            'url' => '/spesialis/poli-anak/list-antrian',
            'columns' => ['Tipe','Dokter'],
            'datas' => ['tipe','dokter']
        ],
        'spesialis/poli-penyakit-mulut' => [
            'title' => 'Spesialis Poli Penyakit Mulut',
            'unit_id' => 15,
            'url' => '/spesialis/poli-penyakit-mulut/list-antrian',
            'columns' => ['Tipe','Dokter'],
            'datas' => ['tipe','dokter']
        ]
    ];
}
