
<?php

Route::get(
    '/',
    function () {
        if (Auth::check()) {
            return redirect('home');
        } else {
            return view('auth.login');
        }
    }
);

Auth::routes();

Route::get('test', 'OralScreeningController@testSvgPdf');

Route::group(
    ['middleware' => 'auth'],
    function () {

        Route::prefix('master')->group(
            function () {
                Route::get('optionPasien', 'IgdController@dataPasienSelectOption');
                Route::get('optionDokter', 'IgdController@dataDokterSelectOption');
                Route::get('getDetailPasien', 'IgdController@dataDetailPasien');
                Route::get('formPasienDetail', 'IgdController@formDetailPasien');
                Route::get('showFormPasienDetail', 'PendaftaranController@showFormDetailPasien');
                Route::post('storeRiwayat', 'RiwayatPasienController@dataRiwayatPasien');
            }
        );

        Route::prefix('wilayah')->group(
            function () {
                Route::get('provinsi', 'WilayahController@selectProvinsi');
                Route::get('kota', 'WilayahController@selectKota');
                Route::get('kecamatan', 'WilayahController@selectKecamatan');
                Route::get('kelurahan', 'WilayahController@selectKelurahan');
                Route::get('get', 'WilayahController@getAlamat');
            }
        );

        Route::group(
            ['middleware' => 'aksesmenu'],
            function () {
        
                Route::get('home', 'HomeController@index');
                Route::get('testForm', 'PendaftaranController@testForm');
                Route::prefix('dashboard')->group(
                    function () {
                        Route::get('countData', 'DashboardController@headerCount');
                    }
                );

                Route::resource(
                    'pendidikan',
                    'PasienPendidikanController', 
                    [
                        'except' => ['create', 'show', 'edit']
                    ]
                );

                Route::prefix('igd')->group(
                    function () {
                        Route::get('', 'IgdController@index');
                        Route::get('dataDetailIgd', 'IgdController@show');
                        Route::post('update', 'IgdController@update');
                        Route::post('store', 'IgdController@getLogIgd');
                        Route::post('listReport', 'IgdController@getLogReport');
                        Route::get('report', 'IgdController@report');
                        Route::get('print/pdf', 'MasterPrintLaporanController@lapIgdToPdf')->name('exportigd.pdf');
                        Route::get('print/excel', 'MasterPrintLaporanController@lapIgdToExcel')->name('exportigd.excel');
                    }
                );

                Route::prefix('admin')->group(
                    function () {

                        Route::prefix('usersGroups')->group(
                            function () {
                                Route::get('/', 'UsersController@getUsersGroups');
                                Route::post('create', 'UsersController@storeUsersGroups');
                                Route::post('update', 'UsersController@updateUsersGroups');
                                Route::post('delete', 'UsersController@deleteUsersGroups');
                                Route::post('getGroupsMenu', 'UsersController@getGroupsMenu');
                            }
                        );

                        Route::resource('users', 'UsersController');
                        Route::prefix('karyawan')->group(
                            function () {
                                Route::get('/', 'KaryawanController@index');
                                Route::post('data', 'KaryawanController@data');
                                Route::get('detail', 'KaryawanController@detail');
                                Route::post('create', 'KaryawanController@create');
                                Route::post('update', 'KaryawanController@update');
                                Route::post('delete', 'KaryawanController@delete');
                            }
                        );

                        Route::resource(
                            'pendidikan',
                            'PasienPendidikanController',
                            [
                                'except' => ['create', 'show', 'edit']
                            ]
                        );
                        Route::post('pendidikan/data', 'PasienPendidikanController@data')->name('pendidikan.data');
                        Route::post('pendidikan/update', 'PasienPendidikanController@update')->name('pendidikan.update');

                        Route::resource(
                            'pekerjaan',
                            'PasienPekerjaanController',
                            [
                                'except' => ['create', 'show', 'edit']
                            ]
                        );
                        Route::post('pekerjaan/data', 'PasienPekerjaanController@data')->name('pekerjaan.data');
                        Route::post('pekerjaan/update', 'PasienPekerjaanController@update')->name('pekerjaan.update');

                        Route::resource(
                            'obat-kategori',
                            'ObatKategoriController',
                            [
                                'except' => ['create', 'show', 'edit']
                            ]
                        );
                        Route::post('obat-kategori/data', 'ObatKategoriController@data')->name('obat-kategori.data');

                        Route::resource(
                            'obat-satuan',
                            'MasterObatSatuanController',
                            [
                                'except' => ['create', 'show', 'edit']
                            ]
                        );

                        Route::post('obat-satuan/data',     'MasterObatSatuanController@data')->name('obat-satuan.data');
                        Route::prefix('diagnosa')->group(
                            function () {
                                Route::get('/', 'DiagnosaController@index');
                                Route::post('data', 'DiagnosaController@data');
                                Route::get('detail', 'DiagnosaController@detail');
                                Route::post('create', 'DiagnosaController@create');
                                Route::post('update', 'DiagnosaController@update');
                                Route::post('delete', 'DiagnosaController@delete');
                            }
                        );
                        Route::resource('datausers',            'UsersController');
                        Route::resource('pasien', 'PasienController');
                        Route::post('pasien/store/{id}', 'PasienController@dataRiwayatPasien');
                        Route::post('pasien/storeondotogram/{id}', 'PasienController@dataRiwayatPasienOndotogram');

                        Route::post('dataPasien',               'PasienController@dataListPasien')->name('pasien.dataPasien');
                        Route::post('updateAlergi',               'PasienController@updateAlergi')->name('pasien.updateAlergi');

                        Route::prefix('tindakan')->group(
                            function () {
                                Route::get('/', 'TindakanController@umum');
                                Route::get('gizi', 'TindakanController@gizi');
                                Route::get('rawatinap', 'TindakanController@rawatInap');
                                Route::post('update', 'TindakanController@update');
                                Route::post('create', 'TindakanController@create');
                                Route::post('delete', 'TindakanController@delete');
                                Route::post('hapus', 'TindakanController@hapus');
                                Route::get('data', 'TindakanController@data');
                                Route::get('data-tarif', 'TindakanController@dataTarif');
                            }
                        );

                        Route::prefix('masterObatSupplier')->group(
                            function () {
                                Route::get('/', 'MasterObatSupplierController@index');
                                Route::post('data', 'MasterObatSupplierController@data');
                                Route::get('detail', 'MasterObatSupplierController@detail');
                                Route::post('create', 'MasterObatSupplierController@create');
                                Route::post('update', 'MasterObatSupplierController@update');
                                Route::post('delete', 'MasterObatSupplierController@delete');
                            }
                        );

                        Route::prefix('masterObat')->group(
                            function () {
                                Route::get('/', 'MasterObatController@index');
                                Route::post('data', 'MasterObatController@data');
                                Route::get('detail', 'MasterObatController@detail');
                                Route::post('create', 'MasterObatController@create');
                                Route::post('update', 'MasterObatController@update');
                                Route::post('delete', 'MasterObatController@delete');
                            }
                        );

                        Route::prefix('masterUnit')->group(
                            function () {
                                Route::get('/', 'MasterUnitController@index');
                                Route::post('data', 'MasterUnitController@data');
                                Route::post('update', 'MasterUnitController@update');
                            }
                        );
                    }
                );

                Route::get('user/{id}/profil', 'UsersController@profil');
                Route::post('user/checkUser', 'UsersController@check_user_exist');

                Route::prefix('oralScreening')->group(
                    function () {
                        Route::get('', 'OralScreeningController@index');
                        Route::post('update', 'OralScreeningController@update');
                        Route::post('updateOdontogram', 'OralScreeningController@updateOdontogram');
                        Route::post('store', 'OralScreeningController@dataOralScreening');
                        Route::get('dataDetailOralScreening', 'OralScreeningController@formOralScreening');
                        Route::post('list-antrian', 'OralScreeningController@listAntrian');
                    }
                );

                Route::prefix('rawatInap')->group(
                    function () {
                        Route::get('', 'RawatInapController@index');
                        Route::post('update', 'RawatInapController@updateRawatInap');
                        Route::post('insertTindakan', 'RawatInapController@insertTindakanRawatInap');
                        Route::post('store', 'RawatInapController@dataRawatInap');
                        Route::get('getKamarType', 'RawatInapController@getKamarType')->name('rawatInap.getKamarType');
                        Route::get('dataDetailRawatInap', 'RawatInapController@formRawatInap');
                    }
                );
                Route::prefix('pendaftaran')->group(
                    function () {
                        Route::get('', 'PendaftaranController@index');
                        Route::get('form', 'PendaftaranController@formPendaftaran');
                        Route::post('store', 'PendaftaranController@dataPendaftaranPasien');
                        Route::post('create', 'PendaftaranController@createPendaftaranPasien');
                        Route::get('checkKtp', 'PendaftaranController@validasiKtp');
                        Route::get('checkSim', 'PendaftaranController@validasiSim');
                        Route::get('checkPassport', 'PendaftaranController@validasiPassport');
                        Route::get('getLastRiwayatPasien', 'PendaftaranController@getRiwayatPasienOralScreening');
                        Route::get('getSubInstalasi', 'PendaftaranController@subInstalasi');
                        Route::get('cetaklabel/{id}', 'PasienController@cetakLabel');
                        Route::get('cetakkartu/{id}', 'PasienController@cetakKartu');
                        Route::get('cetakformulir/{id}', 'PendaftaranController@pdfFormulir');
                        Route::get('detail/{id}', 'PendaftaranController@subInstalasi');
                        Route::get('{id}', 'PendaftaranController@detailKunjunganPasien');
                    }
                );

                Route::prefix('rujukan')->group(
                    function () {
                        Route::get('', 'RujukanController@index');
                        Route::post('create', 'RujukanController@createRujukan');
                        Route::post('update', 'RujukanController@update');
                        Route::get('delete', 'RujukanController@delete');
                    }
                );
            }
        );

        Route::get('user/{id}/profil', 'UsersController@profil');
        Route::post('user/checkUser', 'UsersController@check_user_exist');

        Route::prefix('oralScreening')->group(
            function () {
                Route::get('', 'OralScreeningController@index');
                Route::post('update', 'OralScreeningController@update');
                Route::post('updateOdontogram', 'OralScreeningController@updateOdontogram');
                Route::post('store', 'OralScreeningController@dataOralScreening');
                Route::get('dataDetailOralScreening', 'OralScreeningController@formOralScreening');
                Route::post('list-antrian', 'OralScreeningController@listAntrian');
            }
        );
 
        Route::prefix('rawatInap')->group( 
            function () {
                Route::get('', 'RawatInapController@index');
                Route::post('update', 'RawatInapController@updateRawatInap');
                Route::post('insertTindakan', 'RawatInapController@insertTindakanRawatInap');
                Route::post('store', 'RawatInapController@dataRawatInap'); 
                Route::get('report', 'RawatInapController@report');
                Route::get('list', 'RawatInapController@list'); 
                // Route::get('store', 'RawatInapController@dataRawatInap');
                Route::get('getKamarType', 'RawatInapController@getKamarType')->name('rawatInap.getKamarType');
                Route::get('dataDetailRawatInap', 'RawatInapController@formRawatInap');
                Route::get('print/pdf/lapRawatInap', 'MasterPrintLaporanController@lapRawatInapToPdf');
                Route::get('print/excel/lapRawatInap', 'MasterPrintLaporanController@lapRawatInapToExcel');
            }
        );
        Route::prefix('pendaftaran')->group(
            function () {
                Route::get('', 'PendaftaranController@index');
                Route::get('form/{id?}', 'PendaftaranController@formPendaftaran');
                Route::post('store', 'PendaftaranController@dataPendaftaranPasien');
                Route::post('create', 'PendaftaranController@createPendaftaranPasien');
                Route::get('checkKtp', 'PendaftaranController@validasiKtp');
                Route::get('checkSim', 'PendaftaranController@validasiSim');
                Route::get('checkPassport', 'PendaftaranController@validasiPassport');
                Route::get('getLastRiwayatPasien', 'PendaftaranController@getRiwayatPasienOralScreening');
                Route::get('{id}', 'PendaftaranController@detailKunjunganPasien');
                Route::get('detail/{id}', 'PendaftaranController@subInstalasi');
                Route::get('getSubInstalasi', 'PendaftaranController@subInstalasi');
                Route::get('cetakformulir/{id}', 'PendaftaranController@pdfFormulir');
            }
        );

        Route::prefix('rujukan')->group(
            function () {
                Route::get('', 'RujukanController@index');
                Route::post('create', 'RujukanController@createRujukan');
                Route::post('update', 'RujukanController@update');
                Route::get('delete', 'RujukanController@delete');
            }
        );

        Route::prefix('rujukanEksternal')->group(
            function () {
                Route::get('', 'RujukanEksternalController@index');
                Route::get('add/{id}', 'RujukanEksternalController@show')->name('rujukanEksternal.show');
                Route::get('add', 'RujukanEksternalController@add')->name('rujukanEksternal.add');
                Route::post('create', 'RujukanEksternalController@create');
                Route::post('store', 'DatatablesController@dataRujukanEksternal');
                Route::post('update', 'RujukanEksternalController@update');
                Route::get('delete', 'RujukanEksternalController@delete');
                Route::get('printPdf', 'RujukanEksternalController@printPdf');
                Route::get('printPDFpengantar', 'RujukanEksternalController@printPDFpengantar');
                Route::get('{id}/edit', 'RujukanEksternalController@edit')->name('rujukanEksternal.edit');
            }
        );

                Route::prefix('rujukanEksternal')->group(
                    function () {
                        Route::get('', 'RujukanEksternalController@index');
                        Route::get('add', 'RujukanEksternalController@add')->name('rujukanEksternal.add');
                        Route::post('create', 'RujukanEksternalController@create');
                        Route::post('store', 'DatatablesController@dataRujukanEksternal');
                        Route::post('update', 'RujukanEksternalController@update');
                        Route::get('delete', 'RujukanEksternalController@delete');
                        Route::get('printPdf', 'RujukanEksternalController@printPdf');
                        Route::get('printPDFpengantar', 'RujukanEksternalController@printPDFpengantar');
                        Route::get('add/{id}', 'RujukanEksternalController@show')->name('rujukanEksternal.show');
                        Route::get('{id}/edit', 'RujukanEksternalController@edit')->name('rujukanEksternal.edit');
                    }
                );

                Route::prefix('radiologi')->group(
                    function () {
                        Route::get('', 'RadiologiController@index');
                        Route::get('report', 'RadiologiController@report');
                        Route::post('list', 'RadiologiController@list');
                        Route::post('list-antrian', 'RadiologiController@listAntrian');
                        Route::post('update', 'RadiologiController@update');
                        Route::post('deleteImage', 'RadiologiController@deleteImage');
                        Route::get('print/excel', 'MasterPrintLaporanController@lapRadiologiToExcel')->name('export.excel');
                        Route::get('print/pdf', 'MasterPrintLaporanController@lapRadiologiToPdf')->name('export.pdf');
                        Route::get('{id}', 'RadiologiController@show');
                    }
                );

                Route::prefix('spesialis')->group(
                    function () {
                        Route::get('poli-umum', 'Antrian\PoliUmumController@index');
                        Route::post('poli-umum/list', 'Antrian\PoliUmumController@list');
                        Route::resource('poli-anak', 'Antrian\PoliAnakController')->only('index');
                        Route::resource('poli-bedah-mulut', 'Antrian\PoliBedahMulutController')->only('index');
                        Route::resource('poli-konservasi', 'Antrian\PoliKonservasiController')->only('index');
                        Route::resource('poli-orto', 'Antrian\PoliOrtoController')->only('index');
                        Route::resource('poli-perio', 'Antrian\PoliPerioController')->only('index');
                        Route::resource('poli-prosto', 'Antrian\PoliProstoController')->only('index');
                        Route::post('poli-anak/list', 'Antrian\PoliAnakController@list');
                        Route::post('poli-bedah-mulut/list', 'Antrian\PoliBedahMulutController@list');
                        Route::post('poli-konservasi/list', 'Antrian\PoliKonservasiController@list');
                        Route::post('poli-orto/list', 'Antrian\PoliOrtoController@list');
                        Route::post('poli-perio/list', 'Antrian\PoliPerioController@list');
                        Route::post('poli-prosto/list', 'Antrian\PoliProstoController@list');
                        Route::get('', 'SpesialisController@index');
                        Route::post('list', 'SpesialisController@list');
                        Route::post('update', 'SpesialisController@update');
                        Route::get('{id}', 'SpesialisController@show');
                    }
                );

    }
);
