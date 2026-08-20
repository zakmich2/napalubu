<?php

// src/Service/OrderHasher.php
namespace App\Service;


class OrderHasher
{
    // Metoda šifrování (AES-256-CTR je rychlá a nepotřebuje padding)
    private const METHOD = 'aes-256-ctr';
    
    private string $secretKey;

    public function __construct(string $secretKey)
    {
        $this->secretKey = $secretKey;
    }

    public function encode(int $id): string
    {
        // 1. Vygenerujeme náhodný inicializační vektor (IV) pro vysokou bezpečnost
        $ivLength = openssl_cipher_iv_length(self::METHOD);
        $iv = random_bytes($ivLength);

        // 2. Zašifrujeme ID objednávky
        $encrypted = openssl_encrypt((string)$id, self::METHOD, $this->secretKey, OPENSSL_RAW_DATA, $iv);

        // 3. Spojíme IV a zašifrovaná data dohromady
        $combined = $iv . $encrypted;

        // 4. Převedeme do Base64 a upravíme pro URL (nahrazení +, / a odstranění =)
        return rtrim(strtr(base64_encode($combined), '+/', '-_'), '=');
    }

    public function decode(string $hash): ?int
    {
        $base64 = strtr($hash, '-_', '+/');
        $combined = base64_decode($base64);

        if ($combined === false) {
            return null;
        }

        $ivLength = openssl_cipher_iv_length(self::METHOD);
        if (strlen($combined) <= $ivLength) {
            return null;
        }

        $iv = substr($combined, 0, $ivLength);
        $encrypted = substr($combined, $ivLength);

        $decrypted = openssl_decrypt($encrypted, self::METHOD, $this->secretKey, OPENSSL_RAW_DATA, $iv);

        return $decrypted !== false ? (int)$decrypted : null;
    }
}