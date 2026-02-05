<?php

namespace App\Services;

use App\Contracts\VideoStreamServiceContract;
use App\Exceptions\VideoSegmentException;
use App\Models\VideoViewSession;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Exceptions\VideoSessionException;

class VideoStreamService implements VideoStreamServiceContract
{
    public function getPlaylist(VideoViewSession $session): string
    {
        $playlistPath = $session->video->path . 'master_0_1500.m3u8';

        if (!Storage::disk('media')->exists($playlistPath)) {
            throw new VideoSessionException('Playlist not found');
        }

        $playlist = Storage::disk('media')->get($playlistPath);

        return preg_replace_callback(
            '~master_0_1500_\d+\.ts~i',
            function ($matches) use ($session) {
                $segment = $matches[0];
                $token = $this->generateSegmentToken($segment);

                return route('video.segment', [
                    'session' => $session->id,
                    'segment' => $segment,
                    'token' => $token,
                ]);
            },
            $playlist
        );
    }

    public function getSegmentPath(VideoViewSession $session, string $segment, string $token): string
    {
        $cachedSegment = Cache::pull("video:segment:$token");

        if ($cachedSegment !== $segment) {
            throw new VideoSegmentException('Invalid or reused token');
        }

        $fullPath = $session->video->path . $segment;

        if (!Storage::disk('media')->exists($fullPath)) {
            throw new VideoSegmentException('Segment not found');
        }

        return Storage::disk('media')->path($fullPath);
    }

    public function generateSegmentToken(string $segment): string
    {
        $token = (string) Str::uuid();
        $lifetime = config('video-session.segment_lifetime');
        Cache::put("video:segment:$token", $segment, now()->addSeconds($lifetime));
        return $token;
    }
}
