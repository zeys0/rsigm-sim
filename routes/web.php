<?php

use Illuminate\Support\Facades\Session;

Route::get(
    '/',
    function () {
        if (Session::has('user_id')) {
            return redirect('home');
        } else {
            $data['app']    = array(
                'title'         =>  'RSIGM Sultan Agung',
                'description'   =>  'RSIGM Sultan Agung',
                'keywords'      =>  'RSIGM Sultan Agung',
                'author'        =>  'RSIGM Sultan Agung'
            );
            return view('login', $data);
        }
    }
);

Route::post('login', 'UserController@login');
Route::get('logout', 'UserController@logout');

Route::group(
    ['middleware' => 'login.check'], 
    function () {
        Route::get('home', 'HomeController@index');

        Route::prefix('igd')->group( 
            function () {
                Route::get('',                           'IgdTransaksiController@index');
                Route::post('create',                    'IgdTransaksiController@simpan_igd_transaksi');
                Route::get('print',                      'IgdTransaksiController@cetak_nota_igd_transaksi');
                Route::get('data_igd_transaksi',         'IgdTransaksiController@data_igd_transaksi');
                Route::get('data_detail_igd_transaksi',  'IgdTransaksiController@data_detail_igd_transaksi');
            }
        );

        Route::prefix('pendaftaran')->group(
            function () {
                Route::get('',                           'PendaftaranController@index');
                Route::post('store',                     'PendaftaranController@dataPendaftaranPasien');
                Route::post('create',                    'PendaftaranController@createPendaftaranPasien');
                Route::get('checkKtp',                   'PendaftaranController@validasiKtp');
                Route::get('checkSim',                   'PendaftaranController@validasiSim');
                Route::get('checkPassport',              'PendaftaranController@validasiPassport');
                Route::get('getForm',                    'PendaftaranController@formPendaftaran');
                Route::get('getLastRiwayatPasien',       'PendaftaranController@getRiwayatPasienOralScreening');
            }
        );

        // TODO: Controllernya dipindah
        Route::prefix('master')->group( 
            function () {
                Route::get('optionPasien',                'IgdTransaksiController@dataPasienSelectOption');
                Route::get('optionDokter',                'IgdTransaksiController@dataDokterSelectOption');
                Route::get('getDetailPasien',             'IgdTransaksiController@dataDetailPasien');
                Route::get('formPasienDetail',            'IgdTransaksiController@formDetailPasien');
                Route::get('showFormPasienDetail',        'PendaftaranController@showFormDetailPasien');
                Route::post('storeRiwayat',               'RiwayatPasienController@dataRiwayatPasien');
            }
        );
    }
);