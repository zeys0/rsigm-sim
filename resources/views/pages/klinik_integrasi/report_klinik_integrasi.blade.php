@include('components.base_report_klinik_integrasi', [
'title' => 'Laporan Klinik Integrasi',
'url' => 'klinikIntegrasi/getKlinikIntegrasi',
'columns' => ['NIM', 'Nama Mahasiswa'],
'datas' => ['mahasiswa.username', 'mahasiswa.name'],
'unit_id' => 20,
])
