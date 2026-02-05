<?php

namespace App\Jobs;

use App\Enums\VideoStatus;
use App\Models\Video;
use FFMpeg\FFProbe;
use FFMpeg\Format\Video\X264;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;

class ConvertVideoToHls implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Video $video
    ) {}

    public function handle(): void
    {
        $source = $this->video->path;
        $dir = "{$this->video->id}/hls/";
        $output = "{$this->video->id}/hls/master.m3u8";

        $duration = FFProbe::create()->format(Storage::disk('media')->path($source))
        ->get('duration');
        $format = (new X264)
            ->setKiloBitrate(1500)
            ->setAudioKiloBitrate(128);

        FFMpeg::fromDisk('media')
            ->open($source)
            ->exportForHLS()
            ->setSegmentLength(6)
            ->setKeyFrameInterval(48)
            ->addFormat($format)
            ->save($output);

        $this->video->update([
            'format' => 'hls',
            'path'   => $dir,
            'duration'   => $duration,
            'status' => VideoStatus::Ready,
        ]);
    }
}
