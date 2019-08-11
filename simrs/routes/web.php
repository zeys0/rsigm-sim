<?php
Auth::routes();
Route::get('/test', 'HomeController@index');
Route::get('/home', 'HomeController@index')->name('home');
