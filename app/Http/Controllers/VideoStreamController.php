<?php

namespace App\Http\Controllers;

use App\Contracts\VideoStreamServiceContract;
use App\Exceptions\VideoSegmentException;
use Illuminate\Http\Request;
use App\Exceptions\VideoSessionException;

class VideoStreamController extends Controller
{
    private VideoStreamServiceContract $service;

    public function __construct(VideoStreamServiceContract $service)
    {
        $this->service = $service;
    }

    public function playlist(Request $request)
    {
        $session = $request->attributes->get('videoSession');
        if (!$session) {
            return response()->json(['error' => 'Session not found'], 403);
        }

        try {
            $content = $this->service->getPlaylist($session);
            return response($content, 200, [
                'Content-Type' => 'application/vnd.apple.mpegurl',
                'Cache-Control' => 'no-store',
            ]);
        } catch (VideoSessionException $e) {
            return response()->json(['error' => $e->getMessage()], $e->getCode());
        }
    }

    public function segment(Request $request, string $sessionId, string $segment)
    {
        $session = $request->attributes->get('videoSession');
        if (!$session) {
            return response()->json(['error' => 'Session not found'], 403);
        }

        try {
            $path = $this->service->getSegmentPath($session, $segment, $request->query('token'));
            return response()->file($path, [
                'Cache-Control' => 'no-store',
            ]);
        } catch (VideoSessionException | VideoSegmentException $e) {
            return response()->json(['error' => $e->getMessage()], $e->getCode());
        }
    }
}
