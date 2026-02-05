<?php

namespace App\Http\Controllers;

use App\Contracts\VideoServiceContract;
use App\Http\Requests\StoreVideoRequest;
use App\Jobs\ConvertVideoToHls;

class VideoController extends Controller
{
    private VideoServiceContract $videoService;
    public function __construct(VideoServiceContract $videoService)
    {
        $this->videoService = $videoService;
    }

    public function store(StoreVideoRequest $request)
    {
        $video = $this->videoService->upload(
            $request->file('video'),
            $request->string('title'),
        );
        return back()
            ->with('success', 'Successfully uploaded, after few minutes will be ready to watching')
            ->with('link', route('video.watch', $video));
    }

    public function create()
    {
        return view('video.create');
    }
}
