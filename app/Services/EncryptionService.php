<?php

namespace App\Services;

class EncryptionService
{
    public function encrypt($data)
    {
        $cipher = "AES-256-CBC";
        $key = config('app.key');
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($cipher));
        
        $encrypted = openssl_encrypt(
            serialize($data),
            $cipher,
            $key,
            0,
            $iv
        );
        
        return base64_encode($encrypted . '::' . $iv);
    }

    public function decrypt($encryptedData)
    {
        $cipher = "AES-256-CBC";
        $key = config('app.key');
        
        list($encrypted, $iv) = explode('::', base64_decode($encryptedData), 2);
        
        $decrypted = openssl_decrypt(
            $encrypted,
            $cipher,
            $key,
            0,
            $iv
        );
        
        return unserialize($decrypted);
    }

    public function hash($data)
    {
        return hash('sha256', $data . config('app.key'));
    }
}