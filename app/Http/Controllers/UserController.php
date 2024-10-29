<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Users;
use App\User;

class UserController extends Controller
{
    public function login(Request $request)
    {
        $username = $request->username;
        $password = $request->password;
        $data = Users::where('username', '=', $username)->first();
        if ($data) {
            if (Hash::check($password, $data->password)) {
                Session::put('user_id', $data->id);
                Session::put('fullname', $data->full_name);
                Session::put('email', $data->email);
                Session::flash('message', 'Login success.');

                return redirect('/');
            } else {
                Session::flash('message', 'Passwords not match.');
                $data['app'] = $this->app;

                return view('login', $data);
            }
        } else {
            Session::flash('message', 'Username not found.');
            $data['app'] = $this->app;

            return view('login', $data);
        }
    }

    public function logout()
    {
        Session::flush();

        return redirect('/');
    }

    public function resetPasswordProses(Request $request)
    {
        $tokenData = DB::table('password_resets')->where('email', $request->email)->first();
        if (!$tokenData) {
            $response = [
                'status' => false,
                'message' => 'Link tidak valid atau telah kadaluarsa.'
            ];
            return response()->json($response);
        }

        $tokenValid = Hash::check($request->input('token'), $tokenData->token) ? true : false;

        $currentTime = Carbon::now();
        $tokenTime = Carbon::createFromTimestamp(strtotime($tokenData->created_at));
        $tokenDuration = $currentTime->diffInMinutes($tokenTime);

        if ($tokenDuration > 60) {
            $response = [
                'status' => false,
                'message' => 'Link telah kadaluarsa.'
            ];
            return response()->json($response);
        }

        if (!$tokenValid) {
            $response = [
                'status' => false,
                'message' => 'Link tidak valid atau telah kadaluarsa.'
            ];
            return response()->json($response);
        }

        $password = $request->input('password');

        if (!empty($request->input('password'))) {
            $password = bcrypt($request->input('password'));
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $user->update(
            [
                'password' => $password,
            ]
        );

        if ($user) {
            DB::table('password_resets')->where('email', $request->email)->delete();
            $response = [
                'status' => true,
                'message' => 'Password berhasil diubah.'
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Password berhasil diubah.'
            ];
        }

        return response()->json($response);
    }
}
