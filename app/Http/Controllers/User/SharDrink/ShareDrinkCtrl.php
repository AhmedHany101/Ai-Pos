<?php

namespace App\Http\Controllers\User\SharDrink;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Models\AiAgentDrink;
use App\Services\Crypto\CryptoService;

class ShareDrinkCtrl extends Controller
{
    //her will take encryption id from react then get the drink

    public function sharDrink($code)
    {
        try {

          

            $drink = AiAgentDrink::with([
                'category',
                'creator',
                'materials.material.measurmentUnit',
                'ratings.user'
            ])->where('code', $code)->first();
            if (!$drink) {
                return response()->json([
                    'error' => 'Drink not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $drink
            ]);
        } catch (\Throwable $e) {

            return response()->json([
                'error' => 'Invalid encrypted id',
                'message' => $e->getMessage()
            ], 400);
        }
    }
    private function decryptFromReact($encrypted)
    {
        $key = env('FRONT_SHARED_KEY'); // نفس المفتاح في React
        $method = 'AES-256-CBC';

        $data = base64_decode($encrypted);

        $ivLength = openssl_cipher_iv_length($method);
        $iv = substr($data, 0, $ivLength);
        $ciphertext = substr($data, $ivLength);

        return openssl_decrypt($ciphertext, $method, $key, 0, $iv);
    }
}
