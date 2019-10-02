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
            return view('login_a', $data);
        }
    }
);

Route::post('login', 'UserController@login');
Route::get('logout', 'UserController@logout');

Route::get(
    'blank',
    function () {
        return view('dashboard');
    }
);

Route::group(
    ['middleware' => 'login.check'],
    function () {
        Route::get('home', 'HomeController@index');

        Route::get('testForm', 'HomeController@testForm');
        Route::get('testAddForm', 'HomeController@testAddForm');
        Route::get('testAddForm2', 'HomeController@testAddForm2');

        Route::prefix('dashboard')->group(
            function () {
                Route::get('countData',                   'DashboardController@headerCount');
            }
        );

        Route::prefix('igd')->group(
            function () {
                Route::get('',                           'IgdController@index');
                Route::post('update',                    'IgdController@updateLogIgd');
                Route::post('store',                     'IgdController@getLogIgd');
                Route::get('dataDetailIgd',              'IgdController@formIgd');
            }
        );

        Route::prefix('oralScreening')->group(
            function () {
                Route::get('',                           'OralScreeningController@index');
                Route::post('update',                    'OralScreeningController@updateOralScreening');
                Route::post('store',                     'OralScreeningController@dataOralScreening');
                Route::get('dataDetailOralScreening',    'OralScreeningController@formOralScreening');
            }
        );

        Route::prefix('pendaftaran')->group(
            function () {
                Route::get('',                           'PendaftaranController@index');
                Route::get('form',                       'PendaftaranController@formPendaftaran');
                Route::post('store',                     'PendaftaranController@dataPendaftaranPasien');
                Route::post('create',                    'PendaftaranController@createPendaftaranPasien');
                Route::get('checkKtp',                   'PendaftaranController@validasiKtp');
                Route::get('checkSim',                   'PendaftaranController@validasiSim');
                Route::get('checkPassport',              'PendaftaranController@validasiPassport');
                Route::get('getLastRiwayatPasien',       'PendaftaranController@getRiwayatPasienOralScreening');
                Route::get('pendaftaranDetailPasien',    'PendaftaranController@detailKunjunganPasien');
            }
        );

        // TODO: Controllernya dipindah
        Route::prefix('master')->group(
            function () {
                Route::get('optionPasien',                'IgdController@dataPasienSelectOption');
                Route::get('optionDokter',                'IgdController@dataDokterSelectOption');
                Route::get('getDetailPasien',             'IgdController@dataDetailPasien');
                Route::get('formPasienDetail',            'IgdController@formDetailPasien');
                Route::get('showFormPasienDetail',        'PendaftaranController@showFormDetailPasien');
                Route::post('storeRiwayat',               'RiwayatPasienController@dataRiwayatPasien');
            }
        );
    }
);
