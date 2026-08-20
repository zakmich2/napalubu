<?php

namespace App\Service;

use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class AssetEncryptionService {

    private string $encryptionKey;
    private UrlGeneratorInterface $urlGenerator;

    public function __construct(UrlGeneratorInterface $urlGenerator, string $encryptionKey = "%BvX;.sl&w#LT#8vX7OxUR.KH(%}Ghf%") {
        $this->encryptionKey = $encryptionKey;
        $this->urlGenerator = $urlGenerator;
    }

    public function encryptPath(string $filePath): string {
        $iv = random_bytes(16);
        $encrypted = openssl_encrypt($filePath, 'aes-256-cbc', $this->encryptionKey, 0, $iv);

        if ($encrypted === false) {
            throw new \RuntimeException('Encryption failed');
        }

        // Použití URL-safe Base64
        return rtrim(strtr(base64_encode($iv . $encrypted), '+/', '-_'), '=');
    }

    public function decryptPath(string $encryptedPath): ?string {
        // Oprava Base64 pro správné dekódování
        $data = base64_decode(strtr($encryptedPath, '-_', '+/'), true);

        if (!$data || strlen($data) < 16) {
            return null;
        }

        $iv = substr($data, 0, 16);
        $encrypted = substr($data, 16);

        return openssl_decrypt($encrypted, 'aes-256-cbc', $this->encryptionKey, 0, $iv) ?: null;
    }

    public function generateSecureUrl(string $filePath): string {
        $encryptedPath = $this->encryptPath($filePath);
        return $this->urlGenerator->generate('secure_asset', ['token' => $encryptedPath], UrlGeneratorInterface::ABSOLUTE_URL);
    }

}
