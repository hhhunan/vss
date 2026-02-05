<?php

namespace App\Http\Controllers;

use App\Contracts\VideoSessionServiceContract;
use App\Models\Video;
use Illuminate\Http\Request;

class WatchController extends Controller
{
    private VideoSessionServiceContract $videoSessionService;

    public function __construct(VideoSessionServiceContract $videoSessionService)
    {
        $this->videoSessionService = $videoSessionService;
    }

    public function __invoke(Video $video, Request $request)
    {
        if($video->isPlayable()){
            $sessionId = $this->videoSessionService
                ->create(
                    $video->id,
                    $request->ip(),
                    $request->userAgent()
                );
        }
        return view('video.watch', [
            'video' => $video,
            'sessionId' => $sessionId ?? null,
        ]);
    }
}
