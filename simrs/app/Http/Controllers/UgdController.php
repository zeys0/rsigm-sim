<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use DB;
use App\Users;
use App\M_peg;

class UgdController extends Controller {

  public function __construct() {
    $this->app    = array(
      'title'         =>  'RSIGM Sultan Agung',
      'description'   =>  'RSIGM Sultan Agung',
      'keywords'      =>  'RSIGM Sultan Agung',
      'author'        =>  'RSIGM Sultan Agung'
    );
  }
  
  public function index() {
    $data['app']    = $this->app;
    $data['peg']    = M_peg::get();
    return view('ugd.transaction_ugd', $data);
  }

  public function login(Request $request) {
    $username       = $request->username;
    $password       = $request->password;
    $time_check     = time()-1200;
    $data           = Users::where('username', '=', $username)->first();
    if (count($data) == 0) {
      Session::flash('message', 'Username not found.'); 
      $data['app']  = $this->app;
      return view('login_page', $data);
      // return redirect('/');
    } else {
        if (Hash::check($password, $data->password)) {
          Session::put('user_id',   $data->id         );
          Session::put('fullname',  $data->full_name  );
          Session::put('email',     $data->email      );
          Session::flash('message',       'Login success.'  );
          return redirect('/');
        } else { 
          Session::flash('message', 'Passwords not match.'); 
          $data['app']  =   $this->app;
          return view('login_page', $data);
        }
    }
  }

  public function logout() {
    Session::flush();
    return redirect('/');
  }
}
