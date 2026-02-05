<?php

namespace App\Enums;

enum VideoStatus: string
{
    case Uploaded = 'uploaded';
    case Processing = 'processing';
    case Ready = 'ready';
    case Failed = 'failed';
    case Disabled = 'disabled';

    public function isPlayable(): bool
    {
        return $this === self::Ready;
    }
}
