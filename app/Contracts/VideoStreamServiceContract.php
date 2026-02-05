<?php

namespace App\Contracts;

use App\Models\VideoViewSession;

interface VideoStreamServiceContract
{
    public function getPlaylist(VideoViewSession $session): string;

    public function getSegmentPath(
        VideoViewSession $session,
        string $segment,
        string $token
    ): string;
}
