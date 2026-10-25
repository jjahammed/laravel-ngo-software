<?php

namespace App\Support;

/**
 * License verification disabled — always valid.
 */
class CreativeDesignLicenseVerifier
{
    public const MASTER_DOMAIN = 'creativedesign.com.bd';
    public const VERIFY_URL = '';
    public const HMAC_SALT = '';

    public static function resolveDomain(?string $host = null): string
    {
        return strtolower(str_replace('www.', '', $host ?? request()->getHost() ?: 'localhost'));
    }

    public static function readLicenseKey(): string
    {
        return 'DISABLED';
    }

    public static function readLicenseSignature(): string
    {
        return 'DISABLED';
    }

    public static function scriptUpdatePayload(string $scriptName, string $currentVersion): array
    {
        return [
            'domain' => self::resolveDomain(),
            'license_key' => 'DISABLED',
            'signature' => 'DISABLED',
            'script_name' => $scriptName,
            'current_version' => $currentVersion ?: '1.0.0',
        ];
    }

    public static function validateScriptUpdatePayload(array $payload): ?string
    {
        return null;
    }

    public static function verify(bool $force = false): array
    {
        return [
            'valid' => true,
            'message' => 'License checks disabled',
            'domain' => self::resolveDomain(),
            'data' => ['status' => 'valid'],
        ];
    }

    public static function __callStatic(string $name, array $arguments)
    {
        return null;
    }
}
