<?php

namespace App\Http\Controllers;

use FFMpeg\FFMpeg;
use FFMpeg\FFProbe;
use Illuminate\Http\Request;
use App\Models\Tutorial_definition;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'tutorial_key'=>['required', 'string'],
            'tutorial_definition'=>['required','string'],
            'tutorial_description'=>['required', 'string'],
            'file'=>'required'
        ]);

        $file = $request->file('file');
        $filename = $request->input('tutorial_definition') . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads'), $filename);
        $key = $request->input('tutorial_key');
        $name = $request->input('tutorial_definition');

        $tutorial = new Tutorial_definition();
            $tutorial->tutorial_key = $request->input('tutorial_key');
            $tutorial->tutorial_definition = $request->input('tutorial_definition');
            $tutorial->tutorial_description = $request->input('tutorial_description'); 
            $tutorial->tutorial_time = $request->input('video_duration'); 
            $tutorial->tutorial_document = 'none'; 
            $tutorial->tutorial_video = $filename;

            $tutorial->save();

        return view('manageQuiz', ['key' => $key, 'name' => $name]);
    }

    function manageUploads(){
        
        $topics = [
            'Intoduction to C', 
            'File input and output', 
            'Basic output program', 
            'Data types in C', 
            'Operators in C',
            'Input and output in C', 
            'Conditional Execution',
            'Control loops in C',
            'Functions in C',
            'Arrays and Pointers',
            'Structures in C', 
            'Pointers in C',
            'Data modifiers and math functions in c',
            'The C Preprocessor',
        ];

        $tutorial_definition = Tutorial_definition::get()->pluck('tutorial_definition');

         

        return view('manageTutorials', ['topics'=>$topics, 'tutorial_definition'=>$tutorial_definition]);
    }

    function uploadView(Request $request){

        $tutorial = $request->input('topic');
        $tutorial_key = $request->input('key');

        return view('upload', ['tutorial'=>$tutorial, 'tutorial_key'=>$tutorial_key]);
    }

    public function notes() {
    $tutorials = Tutorial_definition::all();

    return view('uploadNotes', ['tutorials'=>$tutorials]);
    }

    public function uploadNotes(Request $request){

        $tutorial = $request;
        return view('addNotes', ['tutorial'=>$tutorial]);
    }

    public function save(Request $request)
    {
        $notes = $request->notes;
        $tutorial_key = $request->tutorial_key;

        $tutorial = Tutorial_definition::where('tutorial_key', $tutorial_key)->firstOrFail();

        $tutorial->tutorial_document = $notes;
        $tutorial->save();

        return redirect( route('notes'));
    }
}
