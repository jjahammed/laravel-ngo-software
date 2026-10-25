<?php

namespace App\Services;

use Illuminate\Http\Request;

/**
 * License system disabled — all checks pass through.
 */
class LicenseVerificationService
{
    public const MASTER_DOMAIN = 'creativedesign.com.bd';
    public const VERIFY_URL = '';
    public const MASTER_LICENSE_PAGE = '';
    public const SIGNAL_URL = '';
    public const FETCH_URL = '';
    public const HMAC_SALT = '';
    public const VALIDATED_CACHE_HOURS = 0;

    public function currentDomain(?Request $request = null): string
    {
        $request = $request ?? request();

        return strtolower(str_replace(['www.', 'http://', 'https://'], '', $request->getHost() ?: 'localhost'));
    }

    public function isMasterDomain(?Request $request = null): bool
    {
        return false;
    }

    public function cacheKey(?Request $request = null): string
    {
        return '_license_disabled';
    }

    public function getLicenseKey(): ?string
    {
        return 'DISABLED';
    }

    public function getLicenseSignature(): ?string
    {
        return 'DISABLED';
    }

    public function hasLicenseCredentials(): bool
    {
        return true;
    }

    public function ensureWebLicense(Request $request, string $token = ''): mixed
    {
        return null;
    }

    public function enforceFreshLicenseCheck(Request $request): mixed
    {
        return null;
    }

    public function redirectIfMissingLicense(Request $request): mixed
    {
        return null;
    }

    public function enforceAdminLicense(Request $request, bool $creativeDesignOnFailure = false): mixed
    {
        return null;
    }

    public function assertAdminLicenseValid(?Request $request = null): bool
    {
        return true;
    }

    public function verifyWithServer(?Request $request = null, bool $forceRecheck = false, bool $adminAlwaysApi = false): string
    {
        return 'valid';
    }

    public function autoSyncFromMaster(?Request $request = null): bool
    {
        return true;
    }

    public function clearAllLicenseCaches(?Request $request = null): void
    {
    }

    public function __call(string $name, array $arguments)
    {
        return null;
    }
}
