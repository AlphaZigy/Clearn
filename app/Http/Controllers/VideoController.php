<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Models\VideoProgress;

class VideoController extends Controller
{
   public function saveProgress(Request $request)
    {
        $user_id = auth()->user()->id;

        $video_id = $request->video_id;
        $status = $request->status;
        $current_time = $request->current_time;

        $request->validate([
            'video_id' => 'required',
            'status' => 'required|in:playing,paused,completed',
            'current_time' => 'required|numeric|min:0'
        ]);
        
         VideoProgress::updateOrCreate(
            ['user_id' => $user_id, 'tutorial_key' => $video_id],
            ['status' => $status, 'current_time' => $current_time]
        );
        

        return response()->json(['message' => 'Video progress saved successfully'], 200);
    }
}
