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
    Route::get( 'ugd_transaksi',              'UgdTransaksiController@index'                    );
    Route::post('simpan_ugd_transaksi',       'UgdTransaksiController@simpan_ugd_transaksi'     );
    Route::get( 'cetak_nota_ugd_transaksi',   'UgdTransaksiController@cetak_nota_ugd_transaksi' );
    Route::get( 'data_ugd_transaksi',         'UgdTransaksiController@data_ugd_transaksi'       );
    Route::get( 'data_detail_ugd_transaksi',  'UgdTransaksiController@data_detail_ugd_transaksi');

    Route::get( 'get_data_pasien',            'UgdTransaksiController@data_pasien_select_option');
    Route::get( 'get_data_detail_pasien',     'UgdTransaksiController@data_detail_pasien'       );
    Route::get( 'get_data_dokter',            'UgdTransaksiController@data_dokter_select_option');

    Route::get( 'pendaftaran_pasien',         'PendaftaranController@index'                     );
    Route::post('/data_pendaftaran_pasien',    'PendaftaranController@data_pendaftaran_pasien'   );
  // UGD
});