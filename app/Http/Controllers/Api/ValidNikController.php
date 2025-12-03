<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ValidNik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ValidNikController extends Controller
{
    public function verify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nik' => [
                'required',
                'string',
                'min:10',
                'max:16',
                'regex:/^[0-9]+$/',
            ],
        ], [
            'nik.required' => 'NIK harus diisi',
            'nik.min' => 'NIK minimal 10 digit',
            'nik.max' => 'NIK maksimal 16 digit',
            'nik.regex' => 'NIK harus berupa angka',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'data' => null
            ], 422);
        }

        $nik = $request->nik;
        $validNik = ValidNik::where('nik', $nik)->first();

        if (!$validNik) {
            return response()->json([
                'success' => false,
                'message' => 'NIK tidak terdaftar atau tidak aktif',
                'data' => null
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'NIK valid',
            'data' => [
                'nik' => $validNik->nik,
                'full_name' => $validNik->full_name,
            ]
        ]);
    }
}