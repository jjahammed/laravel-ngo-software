<?php

namespace App\Services\SocialMedia\Contracts;

use App\Services\SocialMedia\SocialPostPayload;

interface SocialPlatformPublisher
{
    public function platform(): string;

    public function isEnabled(): bool;

    /**
     * @return array{ok:bool,message:string,response?:mixed}
     */
    public function publish(SocialPostPayload $payload): array;
}
