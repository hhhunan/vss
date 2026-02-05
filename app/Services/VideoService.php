<?php

namespace App\Services;

use App\Contracts\VideoServiceContract;
use App\Jobs\ConvertVideoToHls;
use App\Models\Video;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class VideoService implements VideoServiceContract
{
    /**
     * @throws Throwable
     */
    public function upload(UploadedFile $file, string $title): Video
    {
        return DB::transaction(function () use ($file, $title) {

            $video = Video::create([
                'title' => $title,
                'path' => '',
                'format' => 'mp4',
                'size' => $file->getSize(),
            ]);

            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

            $path = Storage::disk('media')->putFileAs(
                "{$video->id}",
                $file,
                $filename
            );
            $video->update([
                'path' => $path,
                'size' => $file->getSize(),
            ]);

            $video->markUploaded();
            dispatch(new ConvertVideoToHls($video));
            return $video;
        });
    }
}
