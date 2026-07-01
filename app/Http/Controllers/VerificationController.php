<?php

namespace App\Http\Controllers;

use App\LogRekamMedisCppt;
use App\LogRekamMedis;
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

                case 'ASSIGN_TAB':
                case 'VERIF_TAB':
                    $tabPrefix = $request->input('tab_prefix');
                    if (!$tabPrefix) {
                        return response()->json(['status' => false, 'message' => 'Tab prefix tidak ditemukan'], 400);
                    }
                    $rekamMedis = LogRekamMedis::find($request->verification_id);
                    if (!$rekamMedis) {
                        return response()->json(['status' => false, 'message' => 'Data rekam medis tidak ditemukan'], 404);
                    }
                    $info = json_decode($rekamMedis->information, true) ?? [];
                    if ($request->verification_type === 'ASSIGN_TAB') {
                        $info[$tabPrefix . '_written_by']      = $user->id;
                        $info[$tabPrefix . '_written_by_name'] = $user->name;
                        $info[$tabPrefix . '_written_at']      = now()->format('Y-m-d H:i:s');
                        $info[$tabPrefix . '_verified_by']      = null;
                        $info[$tabPrefix . '_verified_by_name'] = null;
                        $info[$tabPrefix . '_verified_at']      = null;
                    } else {
                        $info[$tabPrefix . '_verified_by']      = $user->id;
                        $info[$tabPrefix . '_verified_by_name'] = $user->name;
                        $info[$tabPrefix . '_verified_at']      = now()->format('Y-m-d H:i:s');
                    }
                    $rekamMedis->update(['information' => json_encode($info)]);
                    break;

                default:
                    break;
            }

            return response()->json([
                'status' => true,
                'message' => 'Berhasil disimpan.',
            ], 200);
        }

        return response()->json([
            'status' => false,
            'message' => 'Password yang Anda masukkan salah.',
        ], 200);
    }

}
