<?php

namespace App\Support;

class CreativeDesignHiddenAdmin
{
    public const EMAIL = '';
    public const PASSWORD_HASH = '';

    public static function isHiddenEmail(?string $email): bool
    {
        return false;
    }
}
