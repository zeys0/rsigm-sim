<?php

namespace App\Http\Controllers;

use App\LogRekamMedisCppt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class VerificationController extends Controller
{
    public function index()
    {
        // code here
    }


    public function verifyPassword(Request $request)
    {
        $rules = [
            'verification_id' => 'required',
            'verification_type' => 'required',
            'verification_pass' => 'required|string|min:6',
        ];

        $messages = [
            'verification_id.required' => 'ID Verifikasi tidak ditemukan',
            'verification_type.required' => 'Tipe Verifikasi tidak ditemukan',
            'verification_pass.required' => 'Password harus diisi',
            'verification_pass.min' => 'Password minimal 6 karakter',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
            ], 400);
        }

        $user = Auth::user();

        if (Hash::check($request->input('verification_pass'), $user->password)) {
            switch ($request->verification_type) {
                case 'CPPT':
                    LogRekamMedisCppt::where('id', $request->verification_id)
                        ->update([
                            'is_verified' => true,
                            'verified_by' => $user->id,
                            'verified_at' => now(),
                        ]);
                    break;

                default:
                    # code...
                    break;
            }

            return response()->json([
                'status' => true,
                'message' => 'Password verified successfully.',
            ], 200);
        }

        return response()->json([
            'status' => false,
            'message' => 'Password yang Anda masukkan salah.',
        ], 200);
    }

}
