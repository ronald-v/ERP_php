<?php

namespace App\Helpers;

class Crypto
{
    private const CIPHER = 'aes-256-gcm';
    private const TAG_BYTES = 16;

    public static function encrypt(string $plain): string
    {
        $key = env('CRYPTO_SECRET');
        $iv = random_bytes(openssl_cipher_iv_length(self::CIPHER));
        $tag = '';

        $cipher = openssl_encrypt(
            $plain,
            self::CIPHER,
            $key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag
        );

        return base64_encode($iv . $tag . $cipher);
    }

    public static function decrypt(string $packed, bool $failOnError = false): ?string
    {
        $key = env('CRYPTO_SECRET');
        $bin = base64_decode($packed, true);
        if ($bin === false || strlen($bin) < (openssl_cipher_iv_length(self::CIPHER) + self::TAG_BYTES + 1)) {
            return $failOnError ? null : $packed; // fallback: tratar como texto plano
        }

        $ivLen = openssl_cipher_iv_length(self::CIPHER);
        $iv  = substr($bin, 0, $ivLen);
        $tag = substr($bin, $ivLen, self::TAG_BYTES);
        $ct  = substr($bin, $ivLen + self::TAG_BYTES);

        $plain = openssl_decrypt(
            $ct,
            self::CIPHER,
            $key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag
        );

        // si falla decryption, devolvemos original para compatibilidad
        return $plain === false ? ($failOnError ? null : $packed) : $plain;
    }
}
