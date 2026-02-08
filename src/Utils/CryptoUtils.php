<?php

namespace CoffeePay\Sdk\Utils;

class CryptoUtils
{
    /**
     * Generates a signature for web payment requests.
     *
     * @param string $accountKey
     * @param string $integrityKey
     * @param int $timestamp
     * @return string
     */
    public static function generateWebSignature(string $accountKey, string $integrityKey, int $timestamp): string
    {
        $dataToSign = "{$accountKey}{$timestamp}{$integrityKey}";
        return hash('sha256', $dataToSign);
    }
}
