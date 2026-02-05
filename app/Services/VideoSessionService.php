<?php

namespace App\Services;

use App\Contracts\VideoSessionServiceContract;
use App\Enums\VideoStatus;
use App\Exceptions\VideoSessionException;
use App\Models\Video;
use App\Models\VideoViewSession;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class VideoSessionService implements VideoSessionServiceContract
{
    public function create(int $videoId, string $ip, string $userAgent): string
    {
        $video = Video::where('id', $videoId)
            ->where('status', VideoStatus::Ready)
            ->firstOrFail();

        $session = VideoViewSession::create([
            'id' => (string)Str::uuid(),
            'video_id' => $video->id,
            'ip' => $ip,
            'ua_hash' => sha1($userAgent),
            'expires_at' => now()->addMinutes(config('video.lifetime')),
        ]);
        Cache::put(
            "video:session:{$session->id}",
            $video->id,
            now()->addMinutes(config('video-session.lifetime'))
        );
        return $session->id;
    }

    /**
     * @throws VideoSessionException
     */
    public function validate(string $sessionId, string $ip, string $userAgent): VideoViewSession
    {
        if (!Cache::has("video:session:$sessionId")) {
            throw new VideoSessionException();
        }
        $session = VideoViewSession::with('video')->findOrFail($sessionId);
        if ($session->ip !== $ip) {
            throw new VideoSessionException('IP mismatch');
        }
        if ($session->ua_hash !== sha1($userAgent)) {
            throw new VideoSessionException('User-Agent mismatch');
        }
        return $session;
    }
}
