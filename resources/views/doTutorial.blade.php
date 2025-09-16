<x-app-layout>
    <style>
        .locked {
            pointer-events: none;
            opacity: 0.5;
        }
    </style>

  <div id="content" class='float-right py-16 px-8' style="width: 98%">
    <div class='progress fixed' style="width: 95%">
        <p id="progress" class='rounded-full h-full' style="width: 0%; font-size: small; font-weight: bold; background-color: #d79a01; text-align: center; color: white;" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100">  
           0%
        </p>
    </div> <br>
    
    <div class='pb-4'>
      <p class="font-medium text-2xl text-gray-900">{{ $tutorials->definition }}</p>
    </div>
    
    <div class=" justify-center flex">
     <video id="videoPlayer" controls width="100px" height="50px" src="{{$videoSource}}" style="width: 1500px; height: 500px" />
    </div>

    <div class="bg-white rounded-lg w-full pt-4 ">
        <div class='Progres'>

            <a href="" download><span class="inline-block bg-blue-700 rounded-full px-8 py-1 text-sm font-semibold text-white mr-2 mb-2"> Download tutorial pdf</span></a>
            <a href="#videoPlayer" download><span class="inline-block bg-green-700 rounded-full px-8 py-1 text-sm font-semibold text-white mr-2 mb-2"> Download tutorial video</span></a>
        
            <a href="#notesView" download><span class="inline-block bg-blue-700 rounded-full px-8 py-1 text-sm font-semibold text-white mr-2 mb-2"> Download tutorial pdf</span></a>
            <a href="#videoPlayer" download><span class="inline-block bg-green-700 rounded-full px-8 py-1 text-sm font-semibold text-white mr-2 mb-2"> Download tutorial video</span></a>
            <button id="notes"><span class="inline-block bg-green-700 rounded-full px-8 py-1 text-sm font-semibold text-white mr-2 mb-2"> Read Notes</span></button>
        
        <form method = "POST" action="{{ route('quiz') }}" class="bg-white" style="display: inline">
            @csrf
            <input type="hidden" name="tutorial_key" value="{{ $tutorials['key'] }}">
        <button id="locked" type= "submit" class="locked"><span class="inline-block bg-gray-700 rounded-full px-8 py-1 text-sm font-semibold text-white mr-2 mb-2"> Take a quiz test </span></button>
        </form> 
        </div>
        <br><br>
    </div>

    <div class='progress'>
        <p class='rounded-full h-full' style="width: {{$width}}; font-size: small; font-weight: bold; background-color: {{$color}}; text-align: center; color: white; aria-valuenow="60" aria-valuemin="0" aria-valuemax="100">  
            {{$width}}
        </p>
    </div>

   <div id="notesView" class="bg-white rounded-lg w-full p-8">
    @php
        echo $notes;
    @endphp
   </div>
  </div>
  <script>
    var video = document.getElementById("videoPlayer");
    var video_id = "{{$tutorials->key}}";

    video.addEventListener("play", function() {
        var currentTime = video.currentTime;
        console.log(currentTime);

        $.ajax({
            type: "POST",
            url: "{{route('video.saveProgress')}}",
            data: {
                video_id: video_id,
                status: "playing",
                current_time: currentTime
            },
            headers: {
                "X-CSRF-TOKEN": $('input[name="_token"]').val()
            },
            success: function(response) {
                console.log(response.message);
            },
            error: function(error) {
                console.log(error);
            }
        });
    });

    video.addEventListener("timeupdate", function() {
        var currentTime = video.currentTime;
        console.log(currentTime);
    });

    video.addEventListener("pause", function() {
        var currentTime = video.currentTime;

        $.ajax({
            type: "POST",
            url: "{{route('video.saveProgress')}}",
            data: {
                video_id: video_id,
                status: "paused",
                current_time: currentTime
            },
            headers: {
                "X-CSRF-TOKEN": $('input[name="_token"]').val()
            },
            success: function(response) {
                console.log(response.message);
            },
            error: function(error) {
                console.log(error);
            }
        });
    });

    video.addEventListener("ended", function() {
        console.log('ended');
        var currentTime = video.currentTime;
        console.log(currentTime);

        $.ajax({
            type: "POST",
            url: "{{route('video.saveProgress')}}",
            data: {
                video_id: video_id,
                status: "completed",
                current_time: currentTime
            },
            headers: {
                "X-CSRF-TOKEN": $('input[name="_token"]').val()
            },
            success: function(response) {
                console.log(response.message);
            },
            error: function(error) {
                console.log(error);
            }
        });
    });

    video.addEventListener("ratechange", function() {
        var currentTime = video.currentTime;
        var playbackRate = video.playbackRate;
        console.log(currentTime, playbackRate);

        $.ajax({
            type: "POST",
            url: "{{route('video.saveProgress')}}",
            data: {
                video_id: video_id,
                status: playbackRate > 1 ? "fast forwarded" : "slow motion",
                current_time: currentTime
            },
            headers: {
                "X-CSRF-TOKEN": $('input[name="_token"]').val()
            },
            success: function(response) {
                console.log(response.message);
            },
            error: function(error) {
                console.log(error);
            }
        });
    });
    
    const progressBar = document.getElementById('progress');
    const quizButton = document.getElementById('locked');
    const contentHeight = document.getElementById('content').offsetHeight;
    const scrollableHeight = contentHeight - window.innerHeight;

    window.addEventListener('scroll', () => {
        const scrolled = window.scrollY;
        const progress = (scrolled / scrollableHeight) * 100;
        progressBar.style.width = `${progress}%`;
        progressBar.textContent = `${Math.round(progress)}%`;

        if (progressBar.style.width >= '100%') {
            quizButton.classList.remove('locked');

            $.ajax({
            type: "POST",
            url: "{{route('notes_progress')}}",
            data: {
                tutorial_key: video_id,
                progress: progress,
                 _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                console.log(response.message);
            },
            error: function(error) {
                console.log(error);
            }
        });
        }
    });
  </script>
 </x-app-layout>
