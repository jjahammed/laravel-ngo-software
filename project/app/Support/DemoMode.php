<?php

namespace App\Support;

use App\Models\GeneralSettings;

class DemoMode
{
    protected static ?bool $resolved = null;

    public static function enabled(): bool
    {
        if (static::$resolved !== null) {
            return static::$resolved;
        }

        if (filter_var(config('demo.enabled', false), FILTER_VALIDATE_BOOLEAN)) {
            return static::$resolved = true;
        }

        try {
            $gs = GeneralSettings::find(1);

            return static::$resolved = (bool) ($gs->is_demo_mode ?? false);
        } catch (\Throwable $e) {
            return static::$resolved = false;
        }
    }

    public static function message(): string
    {
        return (string) config('demo.message', 'Demo mode is active. Changes are disabled.');
    }

    public static function reset(): void
    {
        static::$resolved = null;
    }

    public static function adminEmail(): string
    {
        return (string) config('demo.admin_email', 'info@creativedesign.com.bd');
    }

    public static function adminPassword(): string
    {
        return (string) config('demo.admin_password', '12345678');
    }

    public static function userEmail(): string
    {
        return (string) config('demo.user_email', 'creativedesign.com.bd@gmail.com');
    }

    public static function userPassword(): string
    {
        return (string) config('demo.user_password', '12345678');
    }

    public static function matchesDemoAdminCredentials(string $email, string $password): bool
    {
        return strtolower(trim($email)) === strtolower(static::adminEmail())
            && $password === static::adminPassword();
    }

    public static function matchesDemoUserCredentials(string $email, string $password): bool
    {
        return strtolower(trim($email)) === strtolower(static::userEmail())
            && $password === static::userPassword();
    }

    public static function matchesDemoCredentials(string $email, string $password): bool
    {
        return static::matchesDemoAdminCredentials($email, $password);
    }

    public static function resolveDemoAdmin(): ?\App\Models\Admin
    {
        $admin = \App\Models\Admin::query()
            ->where('email', static::adminEmail())
            ->where('verify', 1)
            ->where('role_id', 1)
            ->first();

        if ($admin) {
            return $admin;
        }

        return \App\Models\Admin::query()
            ->where('verify', 1)
            ->where('role_id', 1)
            ->orderBy('id')
            ->first();
    }

    public static function resolveDemoUser(): ?\App\Models\User
    {
        $user = \App\Models\User::query()
            ->where('email', static::userEmail())
            ->where('verified', 1)
            ->first();

        if ($user) {
            return $user;
        }

        return \App\Models\User::query()
            ->where('verified', 1)
            ->orderBy('id')
            ->first();
    }
}
