<?php

namespace App\Support;

class CreativeDesignEnv
{
    public static function path(): string
    {
        $markury = base_path('vendor/markury/src/.env');
        if (file_exists($markury)) {
            return $markury;
        }

        return base_path('.env');
    }

    public static function isWritable(): bool
    {
        $path = self::path();

        return file_exists($path) && is_writable($path);
    }
}
