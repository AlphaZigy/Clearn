<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class VideoPlayer extends Component
{
    public $videoId;
    public $videoSource;

    protected $listeners = [
        'videoPlayed' => 'handleVideoPlayed',
        'videoPaused' => 'handleVideoPaused',
        'videoEnded' => 'handleVideoEnded',
    ];

   public function mount()
    {
        $this->videoSource = $this->getVideoSource();
    }

    public function getVideoSource()
    {
        return route('videos.stream', ['tutorial_video' => $this->videoId]);
    }

    public function handleVideoPlayed($currentTime)
    {
        $userId = auth()->id();

        $record = DB::table('video_progress')
            ->where('user_id', $userId)
            ->where('video_id', $this->videoId)
            ->first();

        if ($record) {
            DB::table('video_progress')
                ->where('user_id', $userId)
                ->where('video_id', $this->videoId)
                ->update([
                    'current_time' => $currentTime,
                    'status' => 'playing',
                ]);
        } else {
            DB::table('video_progress')
                ->insert([
                    'user_id' => $userId,
                    'video_id' => $this->videoId,
                    'current_time' => $currentTime,
                    'status' => 'playing',
                ]);
        }
    }

    public function handleVideoPaused($currentTime)
    {
        $userId = auth()->id();

        DB::table('video_progress')
            ->where('user_id', $userId)
            ->where('video_id', $this->videoId)
            ->update([
                'current_time' => $currentTime,
                'status' => 'paused',
            ]);
    }

    public function handleVideoEnded()
    {
        $userId = auth()->id();

        DB::table('video_progress')
            ->where('user_id', $userId)
            ->where('video_id', $this->videoId)
            ->update([
                'status' => 'completed',
            ]);
    }
    public function render()
    {
        return view('livewire.video-player');
    }
}

