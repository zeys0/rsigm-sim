<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Auth::routes();

Route::get('/', 'HomeController@home');
// Route::get('/testBpjs', 'BpjsVclaimController@getTest');

Route::prefix('pendaftaranOnline')->group(
    function () {
        Route::get('/', 'PendaftaranTmpController@index');
        Route::get('cari', 'PendaftaranTmpController@dataDetailPasienByNikSimPassport');
        Route::post('create', 'PendaftaranTmpController@create');
        Route::put('update', 'UsersController@update');
        Route::post('store', 'UsersController@store');
        Route::delete('delete/{id}', 'UsersController@destroy');
        Route::get('cetak', 'PendaftaranTmpController@cetak');
    }
);

Route::prefix('wilayah')->group(
    function () {
        Route::get('provinsi', 'WilayahController@selectProvinsi');
        Route::get('kota', 'WilayahController@selectKota');
        Route::get('kecamatan', 'WilayahController@selectKecamatan');
        Route::get('kelurahan', 'WilayahController@selectKelurahan');
        Route::get('get', 'WilayahController@getAlamat');
        Route::post('addprovinsi', 'WilayahController@tambahProvinsi');
        Route::post('addkota', 'WilayahController@tambahKota');
        Route::post('addkecamatan', 'WilayahController@tambahKecamatan');
        Route::post('addkelurahan', 'WilayahController@tambahKelurahan');
    }
);

Route::prefix('password')->group(
    function () {
        Route::post('reset_password_proses', 'UserController@resetPasswordProses');
    }
);

Route::get('ketersediaan_ruangan', 'ApiPublicController@ketersediaanRuangan');
Route::get('layanan_rawat_inap', 'ApiPublicController@fotoRuanganRawatInap');

Route::get('test', 'OralScreeningController@testSvgPdf');
Route::get('getNotification', 'NotificationController@getNotification');
Route::post('readNotification', 'NotificationController@read');

Route::group(
    ['middleware' => 'auth'],
    function () {
        Route::prefix('select2')->group(
            function () {
                Route::get('pencarianObat', 'MasterObatController@select2');
                Route::get('batchRacikan', 'MasterObatController@batchRacikan')->name('select2.batchRacikan');
                Route::get('pencarianObatRacikan', 'MasterObatController@select2Racikan');
                Route::get('diagnosa', 'DiagnosaController@select2');
                Route::get('tindakan', 'TindakanController@select2');
                Route::get('dokter', 'KaryawanController@getDokter');
                Route::get('nakes', 'KaryawanController@getNakes');
                Route::get('perawat', 'KaryawanController@getPerawat');
                // Route::get('dokterEksternal', 'DokterEksternalController@select2');
                // Route::get('users', 'KaryawanController@select2allUsers');
            }
        );

        Route::prefix('pages')->group(
            function () {
                Route::post("showRiwayatPelayanan", 'RiwayatPasienController@showRiwayatPelayanan');
            }
        );

        Route::prefix('logRekamMedis')->group(
            function () {
                Route::get('/', 'LogRekamMedisController@kunjungan');
                Route::post('/kunjunganData', 'LogRekamMedisController@kunjunganData');
                Route::post('/update', 'LogRekamMedisController@update');
                Route::post('/create', 'LogRekamMedisController@store');
                Route::post('/createRujukan', 'LogRekamMedisController@storeRujukan');
                Route::get('detail/{id}', 'LogRekamMedisController@show');
                Route::get('/{id}', 'LogRekamMedisController@index');
                Route::get('/unit/{id_unit}', 'LogRekamMedisController@kunjunganPerUnit');
                Route::post('/unit/kunjunganDataPerUnit', 'LogRekamMedisController@kunjunganDataPerUnit');
                Route::post('/reportDataPerUnit', 'LogRekamMedisController@reportDataPerUnit');
                Route::get('/unit/detail/{id}', 'LogRekamMedisController@showUnit');
                Route::view('/unit/6/report', 'pages.dental.report');
                Route::get('print/pdf/logrekamMedis', 'MasterPrintLaporanController@lapDentalToPdf');
                Route::get('/unit/{id_unit}/report/toExcel', 'LogRekamMedisController@exportToExcel');
                Route::post('/updateCheckIndikatorMutu', 'LogRekamMedisController@updateCheckIndikatorMutu');
                Route::get('/print/excel', 'LogRekamMedisController@printExcel');
            }
        );

        Route::resource('logRekamMedisCppt', 'LogRekamMedisCpptController');
        Route::prefix('logRekamMedisCppt')->group(
            function () {
                Route::post('/setDefaultCppt', 'LogRekamMedisCpptController@setDefaultCppt');
                Route::get('/print/{id}', 'LogRekamMedisCpptController@print');

            }
        );

        Route::prefix('rekapitulasi')->group(
            function () {
                Route::get('/pasien', 'RekapitulasiController@pasien');
                Route::get('/pasien/to-excel', 'RekapitulasiController@exportRekapPasienToExcel');
                Route::get('/omset', 'RekapitulasiController@omset');
                Route::get('/10-penanganan-terbanyak', 'RekapitulasiController@penangananTerbanyak');
                Route::post('/dataRekapPasien', 'RekapitulasiController@dataRekapPasien');
                Route::post('/omset', 'RekapitulasiController@dataOmset');
                Route::post('/10-penanganan-terbanyak', 'RekapitulasiController@dataPenangananTerbanyak');
            }
        );

        Route::prefix('master')->group(
            function () {
                Route::get('optionPasien', 'SelectOptionController@dataPasienSelectOption');
                Route::get('optionDokter', 'SelectOptionController@dataDokterSelectOption');
                Route::get('optionMahasiswa', 'SelectOptionController@dataMahasiswaSelectOption');
                Route::get('getDetailPasien', 'SelectOptionController@dataDetailPasien');
                Route::get('getDetailMahasiswa', 'SelectOptionController@dataDetailMahasiswa');
                Route::get('getDetailDokter', 'SelectOptionController@dataDetailDokter');
                Route::get('formPasienDetail', 'IgdController@formDetailPasien');
                Route::get('showFormPasienDetail', 'PendaftaranController@showFormDetailPasien');
                Route::post('storeRiwayat', 'RiwayatPasienController@dataRiwayatPasien');
                Route::get('optionPasienLama', 'SelectOptionController@dataPasienSimLama');
                Route::get('getDetailPasienLama', 'SelectOptionController@getDetailPasienLama');
                Route::get('optionPasienLuar', 'SelectOptionController@dataPasienLuarSelectOption');
                Route::get('getDetailPasienLuar', 'SelectOptionController@dataDetailPasienLuar');
                Route::get('getListObat', 'MasterObatController@listDataObat');
                Route::post("getRiwayatPelayanan", 'RiwayatPasienController@getRiwayatPelayanan');
            }
        );

        Route::get('spesialis/excel', 'MasterPrintLaporanController@lapSpesialisToExcel');
        Route::get('spesialis/pdf', 'MasterPrintLaporanController@lapSpesialisToPdf');
        Route::get('klinikIntegrasi/pdf', 'MasterPrintLaporanController@lapKlinikIntegrasiToPdf');
        Route::get('klinikIntegrasi/excel', 'MasterPrintLaporanController@lapKlinikIntegrasiToExcel');
        Route::get('karyawan/getDokter', 'KaryawanController@getDokter');
        Route::get('pasien/getPasien', 'PasienController@getPasien');
        Route::get('getMahasiswa', 'MahasiswaController@getMahasiswa');
        Route::post('deleteTindakan', 'TindakanController@deleteLogTindakan');
        Route::get('getInfoTarifTindakan', 'SpesialisController@dataTindakanSpesialis');
        Route::get('pendaftaran/billing/cetakPdf', 'BillingController@cetakBilling');
        Route::get('getDiagnosaDetail/{id}', 'DiagnosaController@dataDetail');
        Route::get('getTindakanDetail/{id}', 'TindakanController@dataDetail');
        Route::get('getTarifDetail/{id}', 'TindakanController@dataTarifDetail');

        Route::prefix('dataIcd')->group(
            function () {
                    Route::get('/getIcd9', 'ICD9Controller@getIcd9Data');
                    Route::get('/getIcd10', 'ICD10Controller@getIcd10Data');
            }
        );

        Route::prefix('dokterEksternal')->group(
            function () {
                Route::post('store', 'DokterEksternalController@store');
                Route::get('get_list', 'DokterEksternalController@getList');
            }
        );

        Route::prefix('faskesEksternal')->group(
            function () {
                Route::post('store', 'FaskesEksternalController@store');
                Route::get('get_list', 'FaskesEksternalController@getList');
            }
        );

        Route::prefix('rekanan')->group(
            function () {
                Route::get('/', 'RekananDentalController@index');
                Route::post('store', 'RekananDentalController@store');
                Route::post('update', 'RekananDentalController@update');
                Route::post('delete', 'RekananDentalController@destroy');
                Route::post('data', 'RekananDentalController@data');
            }
        );

        Route::prefix('dashboard')->group(
            function () {
                Route::get('countData', 'DashboardController@headerCount');
                Route::post('countPengunjung', 'DashboardController@pengunjungHarian');
                Route::post('count10PenyakitBesar', 'DashboardController@sepuluhPenyakitBesar');
            }
        );

        Route::prefix('dental')->group(
            function () {
                Route::get('', 'DentalController@list');
                Route::get('pendaftaran', 'DentalController@index');
                Route::post('store', 'DentalController@store');
            }
        );

        Route::post('labDental/pendaftaran', 'LogRekamMedisController@store');
        Route::get('labDental/getFormOrder', 'LogRekamMedisController@getFormOrder');
        Route::view('labDentalDashboard', 'dashboard_lab_dental');

        Route::post('listRencanaKontrol', 'HomeController@listRencanaKontrol');

        // untuk aplicares
        Route::prefix('aplicares')->group(
            function () {
                Route::get('/', 'AplicaresController@index');
                Route::post('/update', 'AplicaresController@update');
                Route::post('/create', 'AplicaresController@create');
                Route::post('/delete', 'AplicaresController@destroy');
                Route::get('/viewTable', 'AplicaresController@viewTable');
            }
        );

        Route::get('oralScreening/print/pdf/oralscreening/{id}', 'OralScreeningController@cetakOralScreening');

        Route::prefix('pendaftaran')->group(
            function () {
                Route::get('/', 'PendaftaranController@index');
                Route::get('print/excel', 'PendaftaranController@pendaftaranPrintExcel');
                Route::get('form', 'PendaftaranController@formPendaftaran');
                Route::post('data', 'PendaftaranController@dataPendaftaranPasien');
                Route::post('create', 'PendaftaranController@createPendaftaranPasien');
                Route::post('createLuar', 'PendaftaranController@createPendaftaranPasienLuar');
                Route::get('checkKtp', 'PendaftaranController@validasiKtp');
                Route::get('checkSim', 'PendaftaranController@validasiSim');
                Route::get('checkPassport', 'PendaftaranController@validasiPassport');
                Route::get('checkKtpLuar', 'PendaftaranController@validasiKtpLuar');
                Route::get('getLastRiwayatPasien', 'PendaftaranController@getRiwayatPasienOralScreening');
                Route::get('cetakformulir/{id}/{temp?}', 'PendaftaranController@pdfFormulir');
                Route::get('cetakformulirRadiologi/{id}', 'PendaftaranController@pdfFormulirRadiologi');
                Route::get('cetaklabel/{id}/{temp?}', 'PasienController@cetakLabel');
                Route::get('cetakkartu/{id}/{temp?}', 'PasienController@cetakKartu');
                Route::get('cetaknorm/{id}/{temp?}', 'PasienController@cetakNoRM');
                Route::get('laporan', 'PendaftaranController@halamanLaporanKunjungan');
                Route::get('laporan/pdf', 'MasterPrintLaporanController@pdfLaporanKunjungan');
                Route::get('laporan/excel', 'MasterPrintLaporanController@excelLaporanKunjungan');
                Route::get('{id}/{tipe?}/{idRekamMedis?}', 'PendaftaranController@detailKunjunganPasien');
                Route::post('billing/update', 'BillingController@saveBillingData');
                Route::post('getDataPendaftaranOnline', 'PendaftaranTmpController@getDataPendaftaranOnline');
                Route::post('importData', 'PendaftaranTmpController@importDataToPendaftaran');
                Route::post('laporanData', 'PendaftaranController@dataLaporanKunjungan');
            }
        );

        Route::post('verification', 'VerificationController@verifyPassword');

        Route::group(
            ['middleware' => 'aksesmenu'],
            function () {

                Route::get('home', 'HomeController@index');

                Route::prefix('satusehat')->group(
                    function () {
                        Route::prefix('organisasi')->group(
                            function () {
                                Route::get('/', 'SatuSehatOrganisasiController@index');
                                Route::post('store', 'SatuSehatOrganisasiController@store');
                                Route::post('data', 'SatuSehatOrganisasiController@data');
                                Route::put('update/{id}', 'SatuSehatOrganisasiController@update');
                            }
                        );

                        Route::prefix('lokasi')->group(
                            function () {
                                Route::get('/', 'SatuSehatLocationController@index');
                                Route::post('/getData','SatuSehatLocationController@getData');
                                Route::post('store', 'SatuSehatLocationController@store');
                                Route::post('update/{id}', 'SatuSehatLocationController@update');

                            }
                        );
                    }
                );

                Route::prefix('admin')->group(
                    function () {
                        Route::prefix('users')->group(
                            function () {
                                Route::get('/', 'UsersController@index');
                                Route::get('{id}', 'UsersController@show');
                                Route::get('{id}/edit', 'UsersController@edit');
                                Route::put('update', 'UsersController@update');
                                Route::post('store', 'UsersController@store');
                                Route::delete('delete/{id}', 'UsersController@destroy');
                            }
                        );

                        Route::prefix('mahasiswa')->group(
                            function () {
                                Route::get('/', 'MahasiswaController@index');
                                Route::post('create', 'MahasiswaController@create');
                                Route::post('update', 'MahasiswaController@update');
                                Route::post('delete', 'MahasiswaController@destroy');
                                Route::post('data', 'MahasiswaController@data');
                                Route::get('detail/{id}', 'MahasiswaController@mahasiswaDetail');
                                Route::get('printTransaction/{id}', 'MahasiswaController@printTransaction');
                                Route::get('dataPasien/{id}', 'MahasiswaController@dataPasien');
                                Route::get('dataBilling/{id}', 'MahasiswaController@dataBilling');
                            }
                        );

                        Route::prefix('usersGroups')->group(
                            function () {
                                Route::get('/', 'UsersController@getUsersGroups');
                                Route::post('store', 'UsersController@storeUsersGroups');
                                Route::post('delete', 'UsersController@deleteUsersGroups');
                                Route::post('getGroupsMenu', 'UsersController@getGroupsMenu');
                                Route::post('update', 'UsersController@updateUsersGroups');
                            }
                        );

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

                        Route::prefix('pendidikan')->group(
                            function () {
                                Route::get('/', 'PasienPendidikanController@index');
                                Route::post('store', 'PasienPendidikanController@store');
                                Route::delete('delete/{id}', 'PasienPendidikanController@destroy');
                                Route::post('data', 'PasienPendidikanController@data');
                                Route::put('update/{id}', 'PasienPendidikanController@update');
                            }
                        );

                        Route::prefix('pekerjaan')->group(
                            function () {
                                Route::get('/', 'PasienPekerjaanController@index');
                                Route::post('store', 'PasienPekerjaanController@store');
                                Route::post('data', 'PasienPekerjaanController@data');
                                Route::put('update/{id}', 'PasienPekerjaanController@update');
                                Route::delete('delete/{id}', 'PasienPekerjaanController@destroy');
                            }
                        );

                        Route::prefix('pasienJenis')->group(
                            function () {
                                Route::get('/', 'PasienJenisController@index');
                                Route::post('store', 'PasienJenisController@store');
                                Route::post('data', 'PasienJenisController@data');
                                Route::put('update/{id}', 'PasienJenisController@update');
                                Route::delete('delete/{id}', 'PasienJenisController@destroy');
                            }
                        );

                        Route::prefix('pasien')->group(
                            function () {
                                Route::get('/', 'PasienController@index');
                                Route::get('/{id}', 'PasienController@show');
                                Route::get('{id}/edit', 'PasienController@edit');
                                Route::put('update/{id}', 'PasienController@update');
                                Route::post('store/{id}', 'PasienController@dataRiwayatPasien');
                                Route::post('storeondotogram/{id}', 'PasienController@dataRiwayatPasienOndotogram');
                                Route::post('dataPasien', 'PasienController@dataListPasien');
                                Route::post('updateAlergi', 'PasienController@updateAlergi');
                                Route::get('getPasien', 'PasienController@getPasien');
                                Route::post('dataPerawatan', 'PasienController@dataRiwayatPerawatan');
                            }
                        );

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

                        Route::prefix('masterUnit')->group(
                            function () {
                                Route::get('/', 'MasterUnitController@index');
                                Route::post('data', 'MasterUnitController@data');
                                Route::post('update', 'MasterUnitController@update');
                            }
                        );

                        Route::prefix('tindakan')->group(
                            function () {
                                Route::get('/', 'TindakanController@umum');
                                Route::get('gizi', 'TindakanController@gizi');
                                Route::get('rawatinap', 'TindakanController@rawatInap');
                                Route::get('teknikRadiologi', 'TindakanController@teknikRadiologi');
                                Route::post('update', 'TindakanController@update');
                                Route::post('create', 'TindakanController@create');
                                Route::post('delete', 'TindakanController@delete');
                                Route::post('hapus', 'TindakanController@hapus');
                                Route::post('data', 'TindakanController@data');
                                Route::get('data-tarif', 'TindakanController@dataTarif');
                                Route::get('lab', 'TindakanController@lab');
                                Route::get('lab/data', 'TindakanController@labData');
                            }
                        );

                        Route::prefix('obat-kategori')->group(
                            function () {
                                Route::get('/', 'ObatKategoriController@index');
                                Route::post('store', 'ObatKategoriController@store');
                                Route::post('data', 'ObatKategoriController@data');
                                Route::put('update/{id}', 'ObatKategoriController@update');
                                Route::delete('delete/{id}', 'ObatKategoriController@destroy');
                            }
                        );

                        Route::prefix('obat-satuan')->group(
                            function () {
                                Route::get('/', 'MasterObatSatuanController@index');
                                Route::post('store', 'MasterObatSatuanController@store');
                                Route::post('data', 'MasterObatSatuanController@data');
                                Route::put('update/{id}', 'MasterObatSatuanController@update');
                                Route::delete('delete/{id}', 'MasterObatSatuanController@destroy');
                            }
                        );

                        Route::prefix('golongan')->group(
                            function () {
                                Route::get('/', 'MasterGolonganObatController@index');
                                Route::post('store', 'MasterGolonganObatController@store');
                                Route::post('data', 'MasterGolonganObatController@data');
                                Route::put('update', 'MasterGolonganObatController@update');
                                Route::delete('delete', 'MasterGolonganObatController@destroy');
                            }
                        );

                        Route::prefix('rute')->group(
                            function () {
                                Route::get('/', 'MasterRutePemberianController@index');
                                Route::post('store', 'MasterRutePemberianController@store');
                                Route::post('data', 'MasterRutePemberianController@data');
                                Route::put('update', 'MasterRutePemberianController@update');
                                Route::delete('delete', 'MasterRutePemberianController@destroy');
                            }
                        );

                        Route::prefix('pabrikan')->group(
                            function () {
                                Route::get('/', 'MasterPabrikanController@index');
                                Route::post('store', 'MasterPabrikanController@store');
                                Route::post('data', 'MasterPabrikanController@data');
                                Route::put('update', 'MasterPabrikanController@update');
                                Route::delete('delete', 'MasterPabrikanController@destroy');
                            }
                        );

                        Route::prefix('sediaan')->group(
                            function () {
                                Route::get('/', 'MasterSediaanController@index');
                                Route::post('store', 'MasterSediaanController@store');
                                Route::post('data', 'MasterSediaanController@data');
                                Route::put('update', 'MasterSediaanController@update');
                                Route::delete('delete', 'MasterSediaanController@destroy');
                            }
                        );

                        Route::prefix('teknikRadiologi')->group(
                            function () {
                                Route::get('', 'RadiologiController@teknikRadiologiIndex');
                                Route::post('store', 'RadiologiController@teknikRadiologiStore');
                                Route::post('update', 'RadiologiController@teknikRadiologiUpdate');
                                Route::delete('delete', 'RadiologiController@teknikRadiologiDelete');
                                Route::get('data-tarif', 'RadiologiController@getDataTarif');
                                Route::post('hapusTarif', 'RadiologiController@hapusTarif');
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

                        Route::prefix('pembelian')->group(function () {
                            Route::get('/', 'LogPembelianController@index');
                            Route::post('data', 'LogPembelianController@data');
                            Route::get('detail', 'LogPembelianController@detail');
                            Route::post('create', 'LogPembelianController@create');
                            Route::get('export',    'LogPembelianController@export');
                        });

                        Route::prefix('stock')->group(function () {
                            Route::get('/',           'LogStockMovementController@index');
                            Route::post('data',       'LogStockMovementController@data');
                            Route::get('stokTerkini', 'LogStockMovementController@stokTerkini');
                            Route::get('riwayat',     'LogStockMovementController@riwayat');
                            Route::get('export',          'LogStockMovementController@export');
                            Route::get('batches/{obat_id}', 'LogStockMovementController@getBatchesByObat');
                            Route::get('fefo-preview', 'LogStockMovementController@fefoPreview');
                            Route::prefix('opname')->group(function () {
                                Route::post('create', 'LogStockOpnameController@create');
                            });
                        });

                        Route::prefix('stock')->group(function () {
                            Route::get('/',           'LogStockMovementController@index');
                            Route::post('data',       'LogStockMovementController@data');
                            Route::get('stokTerkini', 'LogStockMovementController@stokTerkini');
                            Route::get('riwayat',     'LogStockMovementController@riwayat');
                            Route::get('export',          'LogStockMovementController@export');
                            Route::get('batches/{obat_id}', 'LogStockMovementController@getBatchesByObat');
                            Route::get('fefo-preview', 'LogStockMovementController@fefoPreview');
                            Route::prefix('opname')->group(function () {
                                Route::post('create', 'LogStockOpnameController@create');
                            });
                        });

                        Route::prefix('kelompokMahasiswa')->group(
                            function () {
                                Route::get('/', 'KelompokMahasiswaController@index');
                                Route::post('create', 'KelompokMahasiswaController@create');
                                Route::post('update', 'KelompokMahasiswaController@update');
                                Route::post('delete', 'KelompokMahasiswaController@delete');
                                Route::post('data', 'KelompokMahasiswaController@data');
                                Route::get('dataDetail', 'KelompokMahasiswaController@dataDetail');
                            }
                        );

                        Route::prefix('dataBahan')->group(
                            function () {
                                Route::get('/', 'MasterBahanController@index');
                                Route::post('store', 'MasterBahanController@store');
                                Route::post('data', 'MasterBahanController@data');
                                Route::post('update/{id}', 'MasterBahanController@update');
                                Route::delete('delete/{id}', 'MasterBahanController@destroy');
                            }
                        );

                        Route::prefix('rekamedis')->group(
                            function () {
                                Route::get('/', 'RekamMedisController@index');
                                Route::get('/{id}', 'RekamMedisController@show');
                                Route::post('/listData', 'RekamMedisController@listRekamMedis');
                                Route::post('/dataRekamMedis', 'RekamMedisController@dataRekamMedis');
                                Route::post('/dataRiwayatOdontogram', 'RekamMedisController@dataRiwayatOdontogram');
                            }
                        );


                        Route::prefix('masterSpesialis')->group(
                            function () {
                                Route::get('', 'SpesialisController@indexHalaman');
                                Route::post('store', 'SpesialisController@storeHalaman');
                                Route::post('data', 'SpesialisController@dataHalaman');
                                Route::delete('delete/{id}', 'SpesialisController@deleteHalaman');
                                Route::put('update/{id}', 'SpesialisController@updateHalaman');
                                Route::get('getDataHalaman', 'SpesialisController@getDataHalaman');
                            }
                        );

                        Route::prefix('dokterEksternal')->group(
                            function () {
                                Route::get('/', 'DokterEksternalController@index');
                                Route::post('store', 'DokterEksternalController@store');
                                Route::post('data', 'DokterEksternalController@data');
                                Route::delete('delete/{id}', 'DokterEksternalController@delete');
                                Route::post('update/{id}', 'DokterEksternalController@update');
                            }
                        );

                        Route::prefix('pasienLuar')->group(
                            function () {
                                Route::get('/', 'PasienLuarController@index');
                                Route::post('store', 'PasienLuarController@store');
                                Route::post('data', 'PasienLuarController@data');
                                Route::delete('delete/{id}', 'PasienLuarController@delete');
                                Route::post('update/{id}', 'PasienLuarController@update');
                                Route::get('{id}', 'PasienLuarController@detail');
                            }
                        );

                        Route::prefix('faskesEksternal')->group(
                            function () {
                                Route::get('/', 'FaskesEksternalController@index');
                                Route::post('data', 'FaskesEksternalController@data');
                                Route::post('update/{id}', 'FaskesEksternalController@update');
                                Route::delete('delete/{id}', 'FaskesEksternalController@delete');
                            }
                        );

                        Route::prefix('jenistarif')->group(
                            function () {
                                Route::get('', 'TarifJenisController@index');
                                Route::post('/getData', 'TarifJenisController@getData');
                                Route::post('/createData', 'TarifJenisController@createData');
                                Route::post('/editData', 'TarifJenisController@editData');
                                Route::post('/deleteData', 'TarifJenisController@deleteData');
                            }
                        );

                        Route::prefix('ras')->group(
                            function () {
                                Route::get('/', 'MasterRasController@index');
                                Route::post('store', 'MasterRasController@store');
                                Route::delete('delete', 'MasterRasController@delete');
                                Route::post('data', 'MasterRasController@data');
                                Route::put('update/{id}', 'MasterRasController@update');
                            }
                        );

                        Route::prefix('agama')->group(
                            function () {
                                Route::get('/', 'MasterAgamaController@index');
                                Route::post('store', 'MasterAgamaController@store');
                                Route::delete('delete', 'MasterAgamaController@delete');
                                Route::post('data', 'MasterAgamaController@data');
                                Route::put('update/{id}', 'MasterAgamaController@update');
                            }
                        );

                        Route::prefix('icd9')->group(
                            function () {
                                Route::get('/', 'ICD9Controller@index');
                                Route::post('data', 'ICD9Controller@data');
                                Route::post('create', 'ICD9Controller@create');
                                Route::post('update', 'ICD9Controller@update');
                                Route::delete('delete', 'ICD9Controller@delete');
                            }
                        );

                        Route::prefix('icd10')->group(
                            function () {
                                Route::get('/', 'ICD10Controller@index');
                                Route::post('data', 'ICD10Controller@data');
                                Route::post('create', 'ICD10Controller@create');
                                Route::post('update', 'ICD10Controller@update');
                                Route::delete('delete', 'ICD10Controller@delete');
                            }
                        );
                    }
                );

                Route::prefix('billing')->group(
                    function () {
                        Route::get('/', 'BillingController@index');
                        Route::get('listdata', 'BillingController@getDataBilling');
                        Route::get('checkTagihan', 'BillingController@checkTagihan');
                        Route::get('getDataTagihanMahasiswa', 'BillingController@getDataTagihanMahasiswa');
                        Route::get('laporan', 'BillingController@report');
                        Route::post('getReportData', 'BillingController@getListReportData');
                        Route::get('print/pdf', 'MasterPrintLaporanController@lapBillingPdf');
                        Route::get('print/excel', 'MasterPrintLaporanController@lapBillingExcel');

                        Route::get('importFormKlinikIntegrasi', 'BillingController@getDataFormKlinikIntegrasi');
                        Route::get('getDataPasien', 'BillingController@getDataPasien');
                        Route::post('createBilling', 'BillingController@createFormKlinikIntegrasi');
                        Route::post('validation', 'BillingController@validationFormKlinikIntegrasi');

                        Route::post('transaksi/terakhir/{id}', 'MahasiswaController@getTransaksiTerakhir');
                        Route::get('top-up', 'MahasiswaController@topUpMahasiswa');
                        Route::post('deposit', 'MahasiswaController@insertSaldo');

                        Route::get('getTindakanDetailByID', 'TindakanController@getTindakanById');
                        Route::post('updateTindakanDetailByID', 'TindakanController@updateDiskonLogTindakanByID');

                        Route::post('insertPembayaran', 'BillingController@insertPembayaran');
                    }
                );

                Route::prefix('billingAdmin')->group(
                    function () {
                        Route::get('/', 'BillingController@billingAdmin');
                        Route::get('/{id}', 'PendaftaranController@detailKunjunganPasien');
                    }
                );

                Route::prefix('kunjungan')->group(
                    function () {
                        Route::get('/', 'KunjunganController@index');
                        Route::post('data', 'KunjunganController@data');
                        Route::post('hapus', 'KunjunganController@delete');
                    }
                );

                Route::prefix('log_satusehat')->group(function(){
                    Route::get('/', 'SatuSehatController@getLogSatuSehat');
                    Route::get('/detail', 'SatuSehatController@dataDetail');
                    Route::post('/update', 'SatuSehatController@update');
                    Route::post('/list-log', 'SatuSehatController@getData');
                });


                Route::prefix('rawatInap')->group(
                    function () {
                        Route::get('', 'RawatInapController@index');
                        Route::post('update', 'RawatInapController@updateRawatInap');
                        Route::post('insertTindakan', 'RawatInapController@insertTindakanRawatInap');
                        Route::post('store', 'RawatInapController@dataRawatInap');
                        Route::post('datatables', 'RawatInapController@datatables');
                        Route::get('report', 'RawatInapController@report');
                        Route::get('list', 'RawatInapController@list');
                        Route::get('getKamarType', 'RawatInapController@getKamarType');
                        Route::get('dataDetailRawatInap', 'RawatInapController@formRawatInap');
                        Route::get('print/pdf/lapRawatInap', 'MasterPrintLaporanController@lapRawatInapToPdf');
                        Route::get('print/excel/lapRawatInap', 'MasterPrintLaporanController@lapRawatInapToExcel');
                        Route::get('pasien', 'RawatInapController@dataPasienSelectOption');
                        Route::post('deleteTindakan', 'RawatInapController@deleteTindakan');
                    }
                );

                Route::prefix('igd')->group(
                    function () {
                        Route::get('', 'IgdController@index');
                        Route::get('dataDetailIgd', 'IgdController@show');
                        Route::post('update', 'IgdController@update');
                        Route::post('store', 'IgdController@getLogIgd');
                        Route::post('delete_resep', 'IgdController@deleteResep');
                        Route::post('listReport', 'IgdController@getLogReport');
                        Route::get('report', 'IgdController@report');
                        Route::get('print/pdf', 'MasterPrintLaporanController@lapIgdToPdf');
                        Route::get('print/excel', 'MasterPrintLaporanController@lapIgdToExcel');
                    }
                );

                Route::prefix('oralScreening')->group(
                    function () {
                        Route::get('', 'OralScreeningController@index');
                        Route::get('report', 'OralScreeningController@report');
                        Route::post('update', 'OralScreeningController@update');
                        Route::post('updateOdontogram', 'OralScreeningController@updateOdontogram');
                        Route::post('store', 'OralScreeningController@dataOralScreening');
                        Route::get('dataDetailOralScreening', 'OralScreeningController@formOralScreening');
                        Route::post('list-antrian', 'OralScreeningController@listAntrian');
                        Route::post('list', 'OralScreeningController@list');
                        Route::get('dokter', 'OralScreeningController@dataDokterSelectOption');
                        Route::get('pasien', 'OralScreeningController@dataPasienSelectOption');
                        Route::get('print/pdf/lapOralScreening', 'MasterPrintLaporanController@lapOralScreeningToPdf');
                        Route::get('print/excel/lapOralScreening', 'MasterPrintLaporanController@lapOralScreeningToExcel');
                        // Route::get('print/pdf/oralscreening/{id}', 'OralScreeningController@cetakOralScreening');
                    }
                );

                Route::prefix('laporanKeuangan')->group(
                    function () {
                        Route::prefix('penerimaan')->group(
                            function () {
                                Route::post('data', 'LaporanKeuanganController@penerimaanData');
                                Route::get('dataPdf', 'LaporanKeuanganController@pendapatanDataPdf');
                                Route::get('dataExcel', 'LaporanKeuanganController@pendapatanDataExcel');
                                Route::get('/{bulan?}/{tahun?}', 'LaporanKeuanganController@penerimaan');
                            }
                        );

                        Route::prefix('jasaMedis')->group(
                            function () {
                                Route::post('data', 'LaporanKeuanganController@jasaMedisData');
                                Route::get('dataPdf', 'LaporanKeuanganController@jasaMedisDataPdf');
                                Route::get('dataPdf_v2', 'LaporanKeuanganController@jasaMedisDataPdf_v2');
                                Route::get('dataExcel', 'LaporanKeuanganController@jasaMedisDataExcel');
                                Route::get('/{bulan?}/{tahun?}', 'LaporanKeuanganController@jasaMedis');
                            }
                        );

                        Route::prefix('klinikIntegrasi')->group(
                            function () {
                                Route::post('data', 'LaporanKeuanganController@klinikIntegrasiData');
                                Route::get('dataPdf', 'LaporanKeuanganController@klinikIntegrasiDataPdf');
                                Route::get('dataExcel', 'LaporanKeuanganController@klinikIntegrasiDataExcel');
                                Route::get('/{bulan?}/{tahun?}', 'LaporanKeuanganController@klinikIntegrasi');
                            }
                        );

                        Route::prefix('bukuBesar')->group(
                            function () {
                                Route::post('data', 'LaporanKeuanganController@bukuBesarData');
                                Route::get('dataPdf', 'LaporanKeuanganController@bukuBesarDataPdf');
                                Route::get('dataExcel', 'LaporanKeuanganController@bukuBesarDataExcel');
                                Route::get('/{bulan?}/{tahun?}', 'LaporanKeuanganController@bukuBesar');
                            }
                        );
                    }
                );

                Route::prefix('morbiditas')->group(
                    function () {
                        Route::get('', 'MorbiditasController@index');
                        Route::post('datatable', 'MorbiditasController@datatable');
                        Route::get('exportExcel', 'MorbiditasController@exportExcel');
                    }
                );

                Route::prefix('/rincianRanap')->group(
                    function () {
                        Route::get('', 'MorbiditasController@rawatInap');
                        Route::post('data', 'MorbiditasController@dataRawatInap');
                    }
                );
            }
        );

        Route::prefix('satusehat')->group(
            function(){
                Route::get('/','SatuSehatController@index');
                Route::put('update/waktuMulai/{id}', 'SatuSehatController@updateWaktuMulai');
            }
        );

        Route::prefix('logKontrol')->group(
            function () {
                Route::get('/', 'LogKontrolController@index');
                Route::post('data', 'LogKontrolController@data');
            }
        );

        Route::prefix('user')->group(
            function () {
                Route::get('{id}/profil', 'UsersController@profil');
                Route::post('{id}/profil', 'UsersController@updateProfile');
                Route::post('checkUser', 'UsersController@check_user_exist');
            }
        );

        Route::prefix('rawatInap')->group(
            function () {
                Route::get('', 'RawatInapController@index');
                Route::post('update', 'RawatInapController@updateRawatInap');
                Route::post('insertTindakan', 'RawatInapController@insertTindakanRawatInap');
                Route::post('detailTindakan', 'RawatInapController@getDetailTarif');
                Route::post('store', 'RawatInapController@dataRawatInap');
                Route::get('getKamarType', 'RawatInapController@getKamarType')->name('rawatInap.getKamarType');
                Route::get('dataDetailRawatInap', 'RawatInapController@formRawatInap');
            }
        );

        Route::prefix('ibs')->group(
            function () {
                Route::get('', 'RawatInapController@index');
                Route::post('update', 'RawatInapController@updateRawatInap');
                Route::post('insertTindakan', 'RawatInapController@insertTindakanRawatInap');
                Route::post('detailTindakan', 'RawatInapController@getDetailTarif');
                Route::post('store', 'RawatInapController@dataRawatInap');
                Route::get('getKamarType', 'RawatInapController@getKamarType')->name('rawatInap.getKamarType');
                Route::get('dataDetailRawatInap', 'RawatInapController@formRawatInap');
                Route::get('report/{idUnit}', 'LogRekamMedisController@report');
            }
        );

        Route::prefix('farmasi')->group(
            function () {
                Route::get('', 'FarmasiController@index');
                Route::post('list-antrian', 'FarmasiController@listAntrian');
                Route::post('simpan', 'FarmasiController@simpanDataObat');
                Route::post('simpanSemua', 'FarmasiController@simpanSemuaObat');
                Route::post('simpanRacikan', 'FarmasiController@simpanRacikan');
                Route::get('laporan', 'FarmasiController@report');
                Route::get('list', 'FarmasiController@list');
                Route::get('laporan/print/pdf', 'FarmasiController@laporanPdf');
                Route::get('laporan/print/excell', 'FarmasiController@laporanExcell');
                Route::get('cetakLabel/{id}', 'FarmasiController@cetakLabel');
            }
        );

        Route::prefix('rujukan')->group(
            function () {
                Route::get('', 'RujukanController@index');
                Route::post('create', 'RujukanController@createRujukan');
                Route::post('createLabDental', 'RujukanController@createRujukanLabDental');
                Route::post('update', 'RujukanController@update');
                Route::get('delete', 'RujukanController@delete');
            }
        );

        Route::prefix('rujukanEksternal')->group(
            function () {
                Route::get('', 'RujukanEksternalController@index');
                Route::get('add', 'RujukanEksternalController@add');
                Route::post('create', 'RujukanEksternalController@create');
                Route::post('store', 'DatatablesController@dataRujukanEksternal');
                Route::post('update', 'RujukanEksternalController@update');
                Route::get('delete', 'RujukanEksternalController@delete');
                Route::get('printPdf', 'RujukanEksternalController@printPdf');
                Route::get('printPDFpengantar', 'RujukanEksternalController@printPDFpengantar');
                Route::get('add/{id}', 'RujukanEksternalController@show');
                Route::get('{id}/edit', 'RujukanEksternalController@edit');
            }
        );

        Route::prefix('rujukanInternal')->group(
            function () {
                Route::post('create', 'RujukanInternalController@create');
                Route::get('printPdf', 'RujukanInternalController@printPdf');
                Route::get('previewDari/{id}', 'RujukanInternalController@showDari');
                Route::get('previewTujuan/{id}', 'RujukanInternalController@showTujuan');
                Route::post('update', 'RujukanInternalController@update');
                Route::post('updateDari', 'RujukanInternalController@updateDari');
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
                Route::get('print/excel', 'MasterPrintLaporanController@lapRadiologiToExcel');
                Route::get('print/pdf', 'MasterPrintLaporanController@lapRadiologiToPdf');
                Route::get('list_tindakan', 'RadiologiController@getList');
                Route::post('insert_tindakan', 'RadiologiController@insertTindakan');
                Route::post('delete_tindakan', 'RadiologiController@deleteTindakan');
                Route::post('detail_tindakan', 'RadiologiController@getDetailTarif');
                Route::get('{id}', 'RadiologiController@show');
            }
        );

        Route::prefix('spesialis')->group(
            function () {
                Route::prefix('poli-anak')->group(
                    function () {
                        Route::get('', 'SpesialisController@antrian');
                        Route::post('/list-antrian', 'SpesialisController@datatables');
                        Route::get('/report', 'SpesialisController@report');
                    }
                );

                Route::prefix('poli-prosto')->group(
                    function () {
                        Route::get('', 'SpesialisController@antrian');
                        Route::post('/list-antrian', 'SpesialisController@datatables');
                        Route::get('/report', 'SpesialisController@report');
                    }
                );

                Route::prefix('poli-konservasi')->group(
                    function () {
                        Route::get('', 'SpesialisController@antrian');
                        Route::post('/list-antrian', 'SpesialisController@datatables');
                        Route::get('/report', 'SpesialisController@report');
                    }
                );

                Route::prefix('poli-perio')->group(
                    function () {
                        Route::get('', 'SpesialisController@antrian');
                        Route::post('/list-antrian', 'SpesialisController@datatables');
                        Route::get('/report', 'SpesialisController@report');
                    }
                );

                Route::prefix('poli-orto')->group(
                    function () {
                        Route::get('', 'SpesialisController@antrian');
                        Route::post('/list-antrian', 'SpesialisController@datatables');
                        Route::get('/report', 'SpesialisController@report');
                    }
                );

                Route::prefix('poli-bedah-mulut')->group(
                    function () {
                        Route::get('', 'SpesialisController@antrian');
                        Route::post('/list-antrian', 'SpesialisController@datatables');
                        Route::get('/report', 'SpesialisController@report');
                    }
                );

                Route::prefix('poli-penyakit-mulut')->group(
                    function () {
                        Route::get('', 'SpesialisController@antrian');
                        Route::post('/list-antrian', 'SpesialisController@datatables');
                        Route::get('/report', 'SpesialisController@report');
                    }
                );

                Route::prefix('poli-umum')->group(
                    function () {
                        Route::get('', 'SpesialisController@antrian');
                        Route::post('/list-antrian', 'SpesialisController@datatables');
                        Route::get('/report', 'SpesialisController@report');

                        Route::post('listReport', 'Antrian\PoliUmumController@getLogReport');
                        Route::get('print/pdf', 'MasterPrintLaporanController@lapPoliUmumToPdf');
                        Route::get('print/excel', 'MasterPrintLaporanController@lapPoliUmumToExcel');
                    }
                );

                Route::get('/print/pdf', 'MasterPrintLaporanController@lapSpesialisToPdf');
                Route::get('/print/excel', 'MasterPrintLaporanController@lapSpesialisToExcel');
                Route::get('cetakResep/{id}', 'FarmasiController@pdfResep');

                Route::get('', 'SpesialisController@index');
                Route::post('list', 'SpesialisController@list');
                Route::get('{id}', 'SpesialisController@show');
                Route::post('update', 'SpesialisController@update');
                Route::post('delete_resep', 'SpesialisController@deleteResep');
            }
        );

        Route::prefix('klinikIntegrasi')->group(
            function () {
                Route::get('', 'KlinikIntegrasiController@index');
                Route::post('store', 'KlinikIntegrasiController@getLogKlinikIntegrasi');
                Route::post('update', 'KlinikIntegrasiController@update');
                Route::post('delete_resep', 'KlinikIntegrasiController@deleteResep');
                Route::get('/report', 'KlinikIntegrasiController@report');
                Route::post('/list', 'KlinikIntegrasiController@list');

            }
        );

        Route::group(
            ['prefix' => 'dgm'],
            function () {
                Route::get('/', 'DokterGigiMudaController@index');
                Route::get('profil', 'DokterGigiMudaController@profil');
                Route::get('riwayat-transaksi', 'DokterGigiMudaController@riwayatTransaksi');
                Route::get('datapasien', 'DokterGigiMudaController@dataPasien');
                Route::post('getDataPasien', 'DokterGigiMudaController@getDataPasien');
                Route::post('profil/update', 'DokterGigiMudaController@updateProfil');
                Route::post('getHistoryTransaction', 'DokterGigiMudaController@getHistoryTransaction');
            }
        );

        Route::group(
            ['prefix' => 'dashboard_direksi'],
            function () {
                Route::get('/', 'DashboardController@indexDashboardDireksi');
                Route::post('getGrafik', 'DashboardController@grafikPendapatanPengeluaran');
                Route::get('approve/{bulan}/{tahun}', 'DireksiController@approvalKeuangan');
                Route::post('approved', 'DireksiController@updateStatusTindakan');
                Route::post('createLaporanBaru', 'DireksiController@createLaporanPerPeriode');
            }
        );

        Route::group(
            ['prefix' => 'rekapKeuanganHarian'],
            function () {
                Route::get('/', 'RekapKeuanganController@index');
                Route::get('/{bulan}/{tahun}', 'RekapKeuanganController@dataPerPeriode');
                Route::post('getDataPerPeriode', 'RekapKeuanganController@getDataPerPeriode');
            }
        );

        Route::prefix('setting')->group(
            function () {
                Route::prefix('approvalLaporanKeuangan')->group(
                    function () {
                        Route::get('', 'DireksiController@indexSettingApproval');
                        Route::post('/data', 'DireksiController@dataSettingApproval');
                        Route::post('/store', 'DireksiController@storeSettingApproval');
                        Route::put('/update/{id}', 'DireksiController@updateSettingApproval');
                        Route::delete('/delete/{id}', 'DireksiController@destroySettingApproval');
                    }
                );

                Route::prefix('tarifPendaftaran')->group(
                    function () {
                        Route::get('', 'PendaftaranController@tarifPendaftaranIndex');
                        Route::post('updateTarifPendaftaran', 'PendaftaranController@tarifPendaftaranUpdate');
                    }
                );
                Route::prefix('namaDirektur')->group(
                    function () {
                        Route::get('', 'MasterDirekturController@index');
                        Route::post('create', 'MasterDirekturController@create');
                    }
                );
                Route::get('getKaryawan', 'KaryawanController@getKaryawan');
            }
        );

        Route::prefix('demografi')->group(
            function () {
                Route::get('/', 'DemografiController@index');
                Route::get('/getSebaranJenisKelamin', 'DemografiController@getSebaranJenisKelamin');
                Route::get('/getSebaranTipePasien', 'DemografiController@getSebaranTipePasien');
                Route::get('/getSebaranUsiaPasien', 'DemografiController@getSebaranUsiaPasien');
                Route::get('/getSebaranPendidikanPasien', 'DemografiController@getSebaranPendidikanPasien');
                Route::get('/getSebaranPekerjaanPasien', 'DemografiController@getSebaranPekerjaanPasien');
            }
        );

        Route::prefix('bpjsService')->group(
            function () {
                Route::get('cariSep/{param}', 'BpjsVclaimController@getCariSep');
                Route::get('cariPeserta/{param}', 'BpjsVclaimController@getCariPeserta');
                Route::get('cariListRujukanPeserta/{param}', 'BpjsVclaimController@getListRujukan');

                // Referensi
                Route::get('cariDiagnosa', 'BpjsReferensiController@getDiagnosa');
                Route::get('cariFaskes', 'BpjsReferensiController@getFaskes');
                Route::get('cariPoli', 'BpjsReferensiController@getPoli');

                Route::get('cariPropinsi', 'BpjsVclaimController@getPropinsi');
                Route::get('cariKabupaten/{param}', 'BpjsVclaimController@getKabupaten');
                Route::get('cariKecamatan/{param}', 'BpjsVclaimController@getKecamatan');
                Route::get('cariDokter/{param}', 'BpjsVclaimController@getDokter');
                Route::get('cariDpjp', 'BpjsVclaimController@getDpjp');
                Route::get('cariDpjpPoli', 'BpjsVclaimController@getDpjpPoli');
                Route::get('cariSepPeserta/{param}', 'BpjsVclaimController@getSep');
                Route::get('checkSep/{param}', 'BpjsVclaimController@checkSep');
                Route::get('printSep/{param}', 'BpjsVclaimController@printSep');
                Route::put('updateSep', 'BpjsVclaimController@updateSep');
                Route::get('deleteSepPeserta', 'BpjsVclaimController@deleteSep');
                Route::get('deleteSepPesertaManual/{param}', 'BpjsVclaimController@deleteSepManual');

                Route::post('pengajuanSep', 'BpjsVclaimController@postPengajuanSep');
                Route::get('/signature', 'BpjsVclaimController@getSignature');

                Route::view('sep/laporan', 'bpjs.data_sep');
                Route::get('sep/laporan/data', 'BpjsVclaimController@dataApi');


                Route::prefix('rujukan')->group(
                    function () {
                        Route::get('form/{idPendaftaran}/{noSep}', 'BpjsRujukanController@index');
                        Route::post('create', 'BpjsRujukanController@create');
                        Route::put('update', 'BpjsRujukanController@update');
                        Route::get('getDetail', 'BpjsRujukanController@getDetail');
                        Route::post('delete', 'BpjsRujukanController@delete');
                        Route::get('print/{param}', 'BpjsRujukanController@print');
                        Route::view('laporan', 'bpjs.data_rujukan');
                        Route::get('laporan/data', 'BpjsRujukanController@dataApi');
                    }
                );
            }
        );

        Route::prefix('kunjunganBpjs')->group(
            function () {
                Route::view('/', 'pages.kunjungan.kunjungan_pasien_bpjs');
                Route::post('data', 'BpjsVclaimController@kunjungan');
                Route::post('hapus', 'KunjunganController@delete');
                Route::get('dataDetail/{id?}', 'BpjsVclaimController@dataDetail');

                Route::prefix('rencanaKontrol')->group(
                    function () {
                        Route::get('cariDpjp', 'BpjsVclaimRencanaKontrolController@getDpjp');
                        Route::post('insert', 'BpjsVclaimRencanaKontrolController@create');
                        Route::get('dataDetail', 'BpjsVclaimRencanaKontrolController@dataDetail');
                        Route::put('update', 'BpjsVclaimRencanaKontrolController@update');
                        Route::post('delete', 'BpjsVclaimRencanaKontrolController@delete');
                        Route::get('print', 'BpjsVclaimRencanaKontrolController@print');
                        Route::view('laporan', 'bpjs.data_rencana_kontrol');
                        Route::get('laporan/data', 'BpjsVclaimRencanaKontrolController@dataApi');
                    }
                );
            }
        );

        Route::prefix('laporanKeuanganV2')->group(
            function () {
                Route::prefix('penerimaan')->group(
                    function () {
                        Route::get('/', 'LaporanKeuanganV2Controller@penerimaan');
                        Route::post('data', 'LaporanKeuanganV2Controller@penerimaanData');
                        Route::get('dataPdf', 'LaporanKeuanganV2Controller@pendapatanDataPdf');
                        Route::get('dataExcel', 'LaporanKeuanganV2Controller@pendapatanDataExcel');
                    }
                );

                Route::prefix('jasaMedis')->group(
                    function () {
                        Route::post('data', 'LaporanKeuanganController@jasaMedisData');
                        Route::get('dataPdf', 'LaporanKeuanganController@jasaMedisDataPdf');
                        Route::get('dataPdf_v2', 'LaporanKeuanganController@jasaMedisDataPdf_v2');
                        Route::get('dataExcel', 'LaporanKeuanganController@jasaMedisDataExcel');
                        Route::get('/{bulan?}/{tahun?}', 'LaporanKeuanganController@jasaMedis');
                    }
                );
            }
        );

        Route::prefix('i-care')->group(
            function () {
                    Route::get('/FKRTL-url', 'ICareController@getBPJSUrl');
            }
        );

        Route::prefix('pdf')->group(
            function () {
                Route::get('/cpptKlinikIntegrasi/{idPendaftaran}/{namaFile}', 'PdfController@cpptKlinikIntegrasi');
                Route::get('/cpptDsc/{idPendaftaran}/{namaFile}', 'PdfController@cpptDsc');
                Route::get('/suratPengantarRawatInap/{idPendaftaran}/{namaFile}', 'PdfController@pengantarRawatInap');
                Route::get('/ibs/{reportType}/{idPendaftaran}/{namaFile}', 'PdfController@ibs');
                Route::get('/rawatInap/{reportType}/{idPendaftaran}/{namaFile}', 'PdfController@rawatInap');
            }
        );
        Route::get('getTindakanTambahanLabDental', 'TindakanController@getTindakanLabDental');
        Route::get('getMasterTarif', 'TindakanController@getTarifByID');
        Route::post('insertTindakanLabDental', 'TindakanController@insertTindakanLabDental');
        Route::post('insertTindakanTambahanLabDental', 'TindakanController@insertTindakanTambahanLabDental');
        //Route Log Viewer
        Route::get('logs', [\Rap2hpoutre\LaravelLogViewer\LogViewerController::class, 'index']);
    }
);

Route::get('/auth/google', 'AuthProviderController@authGoogle')->name('auth.google');
Route::get('/auth/google/callback', 'AuthProviderController@authGoogleCallback')->name('auth.google.callback');

