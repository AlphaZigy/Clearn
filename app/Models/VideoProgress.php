<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VideoProgress extends Model
{
    use HasFactory;

    protected $table = 'video_progress';
    protected $fillable = ['user_id', 'tutorial_key', 'status', 'current_time'];

    protected static function boot()
    {
        parent::boot();

        static::updating(function ($videoProgress) {
             if ($videoProgress->status == 'completed') {
                    $existingProgress = self::where('user_id', $videoProgress->user_id)
                        ->where('tutorial_key', $videoProgress->tutorial_key)
                        ->where('status', 'completed')
                        ->where('id', '!=', $videoProgress->id)
                        ->first();

                    if ($existingProgress) {
                        throw new Exception('Already completed!');
                    }
                }
        });
    }
}
