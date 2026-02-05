<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoViewSession extends Model
{
    use HasFactory;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id', 'video_id', 'ip', 'ua_hash', 'expires_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime'
    ];

    public function video()
    {
        return $this->hasOne(Video::class, 'id', 'video_id');
    }
}
