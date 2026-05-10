<?php

namespace App\Services\Crypto;

class CryptoService
{
    function decryptFromReact($encrypted)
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
