<?php
Auth::routes();
Route::get('/test', 'HomeController@index');
Route::get('/', function(){
  return view('login_page');
});
