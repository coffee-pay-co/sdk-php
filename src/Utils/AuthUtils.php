<?php

namespace CoffeePay\Sdk\Utils;

class AuthUtils
{
    /**
     * Generates a JWT (HS256) for API authentication.
     *
     * @param string $apiKey
     * @param string $apiSecret
     * @return string
     */
    public static function generateJWT(string $apiKey, string $apiSecret): string
    {
        $header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);
        $now = time();

        $payload = json_encode([
            'iss' => $apiKey,
            'jti' => self::uuidv4(),
            'iat' => $now,
            'exp' => $now + 30, // 30 seconds expiration
        ]);

        $base64UrlHeader = self::base64UrlEncode($header);
        $base64UrlPayload = self::base64UrlEncode($payload);

        $signatureSource = "$base64UrlHeader.$base64UrlPayload";
        $signature = hash_hmac('sha256', $signatureSource, $apiSecret, true);
        $base64UrlSignature = self::base64UrlEncode($signature);

        return "$base64UrlHeader.$base64UrlPayload.$base64UrlSignature";
    }

    private static function base64UrlEncode(string $data): string
    {
        return str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($data));
    }

    private static function uuidv4(): string
    {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
