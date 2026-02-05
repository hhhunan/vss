<?php

namespace App\Contracts;

use App\Models\VideoViewSession;

interface VideoSessionServiceContract
{
    public function create(int $videoId, string $ip, string $userAgent): string;

    public function validate(
        string $sessionId,
        string $ip,
        string $userAgent
    ): VideoViewSession;
}
