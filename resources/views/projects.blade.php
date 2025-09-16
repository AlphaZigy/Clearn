<x-app-layout>
    <div class='float-right py-2 px-8 mt-8 mb-4' style="width: 98%; margin-top: 5em">
        @if (!$submission)
            <!-- Show the Code Editor if no submission exists -->
            <div class="bg-gray-200 shadow-md w-full flex-1 px-8 pt-0 pb-4 mt-4">
                <h1 class="font-medium text-4xl text-gray-700 py-4">Submit Your Project</h1>
                <form method="POST" action="{{ route('submit.code') }}">
                    @csrf
                    <div class="cm-s-default">
                        <textarea id="code-editor" name="code" class="w-full h-64 border border-gray-300">
                            // Write your C program here...
                        </textarea>
                    </div>
                    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-md mt-4">Submit
                        Code</button>
                </form>
            </div>

            <!-- Scripts for CodeMirror -->
            <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.6/codemirror.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.6/mode/clike/clike.min.js"></script>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.6/codemirror.min.css">
            <script>
                var editor = CodeMirror.fromTextArea(document.getElementById("code-editor"), {
                    mode: "text/x-c",
                    lineNumbers: true,
                    extraKeys: {
                        "Ctrl-Space": "autocomplete"
                    }
                });
            </script>
        @else
            <!-- Show the Submitted Code and Status if submission exists -->
            <div class="bg-gray-100 shadow-md w-full flex-1 px-8 pt-0 pb-8 mt-4">
                <div class="bg-green-700 rounded-lg shadow-md w-full flex-1 px-8 pt-0 pb-8">
                    <h1 class="font-medium text-6xl text-gray-300 py-8">Your Submitted Project</h1>
                </div>
                <!-- Display the submitted code -->
                <p class="text-lg font-semibold">Submitted Code:</p>
                <div class="bg-gray-200 p-4 rounded-lg">
                    <pre class="whitespace-pre-wrap">{{ $submission->code }}</pre>
                </div>

                <!-- Display the status with color indicators -->
                <p class="mt-4 text-lg font-semibold">Status:
                    @if ($submission->status == 'reviewed')
                        <span class="text-green-500 font-bold">Reviewed</span>
                    @else
                        <span class="text-gray-500 font-bold">Pending Review</span>
                    @endif
                </p>

                <div class="mt-4">
                    <!-- Optionally, you can add buttons for resubmission or viewing details -->
                    <a href="" class="bg-blue-500 text-white px-4 py-2 rounded-md">Edit Submission</a>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
