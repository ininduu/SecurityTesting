<?php

namespace App\Helpers;

class CryptoHelper
{
    // Karakter valid (62 karakter: a-z, A-Z, 0-9)
    private static $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

    // Enkripsi: Caesar => Vigenere
    public static function encrypt(string $plaintext, string $pin): string
    {
        // 1. Caesar
        $caesar = self::caesarEncrypt($plaintext, $pin);
        // 2. Vigeere
        return self::vigenereEncrypt($caesar, $pin);
    }

    // Dekripsi: Vigenere => Caesar
    public static function decrypt(string $ciphertext, string $pin): string
    {
        // 1. Vigenere decrypt
        $afterVigenere = self::vigenereDecrypt($ciphertext, $pin);
        // 2. Caesar decrypt
        return self::caesarDecrypt($afterVigenere, $pin);
    }

    /* ================== CAESAR ================== */

    private static function caesarEncrypt(string $text, string $pin): string
    {
        $shift = self::pinToShift($pin);
        return self::shiftText($text, $shift);
    }

    private static function caesarDecrypt(string $text, string $pin): string
    {
        $shift = self::pinToShift($pin);
        return self::shiftText($text, -$shift);
    }

    //mengonversi pin menjadi nilai prgeseran
    private static function pinToShift(string $pin): int
    {
        $sum = 0;
        for ($i = 0; $i < strlen($pin); $i++) {
            $sum += ord($pin[$i]);
        }
        return $sum % strlen(self::$chars);
    }

    //proses pergeseran teks per karakter
    private static function shiftText(string $text, int $shift): string
    {
        $chars = self::$chars;
        $mod = strlen($chars);
        $result = '';

        for ($i = 0; $i < strlen($text); $i++) {
            $char = $text[$i];
            $pos = strpos($chars, $char);

            if ($pos !== false) {
                $newPos = ($pos + $shift + $mod) % $mod;
                $result .= $chars[$newPos];
            } else {
                $result .= $char;
            }
        }

        return $result;
    }

    /* ================== VIGENERE ================== */

    private static function vigenereEncrypt(string $text, string $pin): string
    {
        return self::vigenereShift($text, $pin, true);
    }

    private static function vigenereDecrypt(string $text, string $pin): string
    {
        return self::vigenereShift($text, $pin, false);
    }

    private static function vigenereShift(string $text, string $pin, bool $encrypt): string
    {
        $chars = self::$chars;
        $mod = strlen($chars);
        $result = '';
        $pinLength = strlen($pin);

        for ($i = 0; $i < strlen($text); $i++) {
            $char = $text[$i];
            $pos = strpos($chars, $char);

            if ($pos !== false) {
                $keyChar = $pin[$i % $pinLength];
                $keyShift = strpos($chars, $keyChar);

                $newPos = $encrypt 
                    ? ($pos + $keyShift) % $mod 
                    : ($pos - $keyShift + $mod) % $mod;

                $result .= $chars[$newPos];
            } else {
                $result .= $char;
            }
        }

        return $result;
    }
}