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

        Route::prefix('ugd')->group( 
            function () {
                Route::get('',                           'UgdTransaksiController@index');
                Route::post('create',                    'UgdTransaksiController@simpan_ugd_transaksi');
                Route::get('print',                      'UgdTransaksiController@cetak_nota_ugd_transaksi');
                Route::get('data_ugd_transaksi',         'UgdTransaksiController@data_ugd_transaksi');
                Route::get('data_detail_ugd_transaksi',  'UgdTransaksiController@data_detail_ugd_transaksi');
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
            }
        );

        // TODO: Controllernya dipindah
        Route::prefix('master')->group( 
            function () {
                Route::get('optionPasien',                'UgdTransaksiController@dataPasienSelectOption');
                Route::get('optionDokter',                'UgdTransaksiController@dataDokterSelectOption');
                Route::get('getDetailPasien',             'UgdTransaksiController@dataDetailPasien');
            }
        );
    }
);