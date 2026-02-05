<?php

namespace App\Contracts;
use App\Models\Video;
use Illuminate\Http\UploadedFile;
interface VideoServiceContract
{
    public function upload(
        UploadedFile $file,
        string $title,
    ): Video;
}
