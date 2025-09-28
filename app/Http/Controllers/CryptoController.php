<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;

class CryptoController extends Controller
{
    public function hashPassword(Request $request)
    {
        $password = $request->input('password');
        $hashedPassword = Hash::make($password);

        return response()->json(['hashed_password' => $hashedPassword]);
    }

    public function verifyPassword(Request $request)
    {
        $password = $request->input('password');
        $hashedPassword = $request->input('hashed_password');

        if (Hash::check($password, $hashedPassword)) {
            return response()->json(['message' => 'Password is correct']);
        } else {
            return response()->json(['message' => 'Password is incorrect']);
        }
    }

    public function encryptData(Request $request)
    {
        $data = $request->input('data');
        $encryptedData = Crypt::encryptString($data);

        return response()->json(['encrypted_data' => $encryptedData]);
    }

    public function decryptData(Request $request)
    {
        $encryptedData = $request->input('encrypted_data');

        try {
            $decryptedData = Crypt::decryptString($encryptedData);
            return response()->json(['decrypted_data' => $decryptedData]);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return response()->json(['message' => 'Decryption failed'], 400);
        }
    }
}
