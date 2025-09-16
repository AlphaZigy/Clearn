<x-lecturer-layout>
    <div class="float-right py-16 px-8 mt-8" style="width: 98%">
        <h1>Upload Tutorial</h1>
        <form id="uploadForm" action="{{route('uploadpost')}}" method="POST" enctype="multipart/form-data" class="bg-white rounded-md overflow-hidden shadow px-4 py-6 mb-8 border border-gray-400">
            @csrf
            <div class="w-full flex-1 px-8">
                <x-input-label for="tutorial_key" :value="__('Tutorial key')" />
                <x-text-input id="tutorial_key" class="block mt-1 w-full" type="text" name="tutorial_key" value="{{$tutorial_key}}" required/>
            </div>

            <div class="w-full flex-1 px-8 pt-4">
                <x-input-label for="tutorial_definition" :value="__('Title')" />
                <x-text-input id="tutorial_definition" class="block mt-1 w-full" type="text" value="{{$tutorial}}" name="tutorial_definition" required/>
            </div>
            <div class="w-full flex-1 px-8 pt-4">
                <x-input-label for="tutorial_description" :value="__('Description')" />
                <textarea class="form-control w-full rounded-lg" id="tutorial_description" name="tutorial_description" rows="3" placeholder="Enter tutorial description" required></textarea>
            </div>

            <div class="w-full flex-1 px-8 pt-4 pb-6">
                <x-input-label for="file" value="{{'Upload Video for '.$tutorial_key}}" />
                <input type="file" class="form-control-file w-full rounded-lg" id="file" name="file" accept="video/*" required>
            </div>
            <input type="hidden" id="video_duration" name="video_duration" value="">

            <input class="font-medium text-2xl text-teal-900 pb-4" name="key" value="{{ $tutorial_key }}" style="display: none">
            <button type="submit" 
                class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                Next
            </button>
        </form>
    </div>

    <script>
        document.getElementById('file').addEventListener('change', function(event) {
            var file = event.target.files[0];
            if (file) {
                var video = document.createElement('video');
                video.preload = 'metadata';

                video.onloadedmetadata = function() {
                    window.URL.revokeObjectURL(video.src);
                    var duration = video.duration;
                    document.getElementById('video_duration').value = duration;
                }

                video.src = URL.createObjectURL(file);
            }
        });

        document.getElementById('uploadForm').addEventListener('submit', function(event) {
            var duration = document.getElementById('video_duration').value;
            if (!duration) {
                event.preventDefault();
                alert('Video duration could not be determined. Please try a different video file.');
            }
        });
    </script>
</x-lecturer-layout>
