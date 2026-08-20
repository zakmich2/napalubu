<?php

namespace App\Service;
use App\Entity\NaPalubuOrder;

/**
 * Description of NebrichSPZ_API
 *
 * @author johan
 */
class NebrichSPZ_API {

    private string $appKey;
    private string $appSecret;

    private string $baseUrl = 'https://88.102.24.91:443';
    private string $apiPath = '/artemis/api/resource/v1/vehicle/single/add';
    
    public function __construct(
        string $appKey,
        string $appSecret
    ) {
        $this->appKey = $appKey;
        $this->appSecret = $appSecret;
    }
    
    public function AddVehicleByOrder($SPZ, NaPalubuOrder $order):array{
        $name = $order->getTerm()->getBoat()->getName();
        
        return $this->AddVehicleByDates($SPZ, $name, $order->getTerm()->getDateFrom(), $order->getTerm()->getDateTo());        
    }
    
    public function AddVehicleByDates($SPZ, $name, \DateTime $dateStart, \DateTime $dateEnd): array{
        $dateStart = new \DateTime($dateStart->format('Y-m-d\TH:i:s'), new \DateTimeZone('Europe/Prague'));
        $dateStart = $dateStart->format('Y-m-d\TH:i:sP');
        
        $dateEnd = new \DateTime($dateEnd->format('Y-m-d\TH:i:s'), new \DateTimeZone('Europe/Prague'));
        $dateEnd = $dateEnd->format('Y-m-d\TH:i:sP');
        
        return $this->addVehicle($SPZ, '9', $name, $dateStart, $dateEnd);
    }

    public function addVehicle(
        string $plateNo,
        string $vehicleGroupIndexCode,
        string $personFamilyName,
        string $effectiveDate,
        string $expiredDate
    ): array {

        $payload = [
            'plateNo' => $plateNo,
            'vehicleGroupIndexCode' => $vehicleGroupIndexCode,
            'personFamilyName' => $personFamilyName,
            'effectiveDate' => $effectiveDate,
            'expiredDate' => $expiredDate,
        ];

        $timestamp = (string) round(microtime(true) * 1000);
        $nonce = $this->generateUuid();

        [$signature, $signatureHeaders] = $this->createSignature(
            'POST',
            $this->apiPath,
            $timestamp,
            $nonce
        );

        $headers = [
            'Accept: */*',
            'Content-Type: application/json',
            'x-ca-key: ' . $this->appKey,
            'x-ca-nonce: ' . $nonce,
            'x-ca-timestamp: ' . $timestamp,
            'x-ca-signature: ' . $signature,
            'x-ca-signature-headers: ' . $signatureHeaders,
        ];

        $ch = curl_init($this->baseUrl . $this->apiPath);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_TIMEOUT => 30,
        ]);

        $response = curl_exec($ch);

        if ($response === false) {
            throw new RuntimeException(curl_error($ch));
        }

        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        return [
            'status' => $status,
            'response' => json_decode($response, true),
            'raw' => $response,
        ];
    }

    private function createSignature(
        string $method,
        string $apiPath,
        string $timestamp,
        string $nonce
    ): array {

        $accept = '*/*';
        $contentType = 'application/json';

        $signatureHeaderNames = 'x-ca-key,x-ca-nonce,x-ca-timestamp';

        $canonicalHeaders =
            "x-ca-key:{$this->appKey}\n" .
            "x-ca-nonce:{$nonce}\n" .
            "x-ca-timestamp:{$timestamp}\n";

        $stringToSign =
            $method . "\n" .
            $accept . "\n" .
            "\n" .
            $contentType . "\n" .
            "\n" .
            $canonicalHeaders .
            $apiPath;

        $signature = base64_encode(
            hash_hmac(
                'sha256',
                $stringToSign,
                $this->appSecret,
                true
            )
        );

        return [$signature, $signatureHeaderNames];
    }

    private function generateUuid(): string
    {
        $data = random_bytes(16);

        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

        return vsprintf(
            '%s%s-%s-%s-%s-%s%s%s',
            str_split(bin2hex($data), 4)
        );
    }

}
