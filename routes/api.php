<?php

use Illuminate\Http\Request;

Route::group(
    [
        'prefix' => 'v1',
        'middleware' => 'cors'
    ],
    function(){
        Route::post( 'login', 'AuthController@login' );
        route::get( 'home', 'ApiController@home' );
        Route::get( 'pasien', 'ApiPublicController@getDataPasien' );
        Route::get( 'getPasienByNIK', 'ApiPublicController@getPasienByNIK' );
    }
);
