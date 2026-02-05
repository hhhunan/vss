<?php

namespace App\Models;

use App\Enums\VideoStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Video extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'path',
        'format',
        'status',
        'duration',
        'size',
    ];
    protected $casts = [
        'status' => VideoStatus::class,
    ];

    public function sessions(): HasMany
    {
        return $this->hasMany(VideoViewSession::class);
    }
    public function markUploaded(): void
    {
        $this->update(['status' => VideoStatus::Uploaded]);
    }

    public function markProcessing(): void
    {
        $this->update(['status' => VideoStatus::Processing]);
    }

    public function markReady(): void
    {
        $this->update([
            'status' => VideoStatus::Ready,
        ]);
    }

    public function markFailed(): void
    {
        $this->update(['status' => VideoStatus::Failed]);
    }

    public function disable(): void
    {
        $this->update(['status' => VideoStatus::Disabled]);
    }

    public function isPlayable(): bool
    {
        return $this->status->isPlayable();
    }
}
