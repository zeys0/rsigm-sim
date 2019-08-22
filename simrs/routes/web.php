<?php
use Illuminate\Support\Facades\Session;
// Auth::routes();

Route::get('/', function(){
  if (Session::has('user_id')) {
    return redirect ('home');
  } else {
    $data['app']    = array(
        'title'         =>  'RSIGM Sultan Agung',
        'description'   =>  'RSIGM Sultan Agung',
        'keywords'      =>  'RSIGM Sultan Agung',
        'author'        =>  'RSIGM Sultan Agung'
    );
    return view('login_page', $data);
  }
});

Route::post('login', 'UserController@login');
Route::get('logout', 'UserController@logout');

Route::group(['middleware'=>'login.check'], function(){
  Route::get('home', 'HomeController@index');

  // UGD
    Route::get('transaction_ugd', 'UgdController@index');
});