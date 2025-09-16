<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    public function showSubmissionForm()
    {
        // Fetch the student's submission if it exists
        $submission = Submission::where('user_reg_number', Auth::user()->registration_number)->first();

        return view('projects', compact('submission'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = auth()->user();

        $user_reg_number = $user->registration_number;
        Submission::create([
            'user_reg_number' => $user_reg_number,
            'code' => $request->input('code'),
            'status' => 'pending', 
        ]);

        return back()->with('success', 'Code submitted successfully!');
    }

    public function index()
    {
        // Get all submissions for the lecturer view
        $submissions = Submission::with('student')->get();

        return view('showSubmissions', compact('submissions'));
    }

    public function show(Submission $submission)
    {
        // Show a specific submission
        return view('show', compact('submission'));
    }

    public function update(Request $request, Submission $submission)
    {
        // Validate the request
        $request->validate([
            'status' => 'required|in:pending,reviewed',
        ]);

        // Update the submission status
        $submission->update([
            'status' => $request->input('status'),
        ]);

        // Redirect back with success message
        return redirect()->route('lecturer.submissions.index')
            ->with('success', 'Submission status updated successfully.');
    }
}
