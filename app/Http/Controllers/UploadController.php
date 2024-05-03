<?php

namespace App\Http\Controllers;

use FFMpeg\FFProbe;
use App\Models\Tutorial;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'tutorial_key'=>['required', 'string'],
            'tutorial_definition'=>['required','string'],
            'tutorial_description'=>['required', 'string'],
            'tutorial_video'=>['required', 'file', 'mimes:mp4,mov,avi']
        ]);

        $file = $request->file('file');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads'), $filename);

        $ffprobe = FFProbe::create();
        $duration = $ffprobe->format($request->file('tutorial_video'))->get('duration');

        $tutorial = new Tutorial();
            $tutorial->tutorial_key = $request->input('tutorial_key');
            $tutorial->tutorial_definition = $request->input('tutorial_definition');
            $tutorial->tutorial_description = $request->input('tutorial_description'); 
            $tutorial->tutorial_time = $duration; 
            $tutorial->tutorial_document = null; 
            $tutorial->tutorial_video = $filename;

        $tutorial->save();

          return redirect('/lecturerDashboard');
    }
}
