 <!DOCTYPE html>
 <html lang="en">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta http-equiv="X-UA-Compatible" content="ie=edge">
     <link rel="stylesheet" href="/css/allcss.css">

     <script src="/public/jquery/src/ajax/script.js"></script>
     <script src="/public/js/jquery.min.js"></script>
     <title>Document</title>
 </head>

 <body>

     <style>
         .locked {
             pointer-events: none;
             opacity: 0.5;
         }

         .navbar {
             margin-top: 1em;
             display: flex;
             flex-direction: row;
             align-items: center;
             justify-content: space-between;
             background-color: #014549;
             color: rgb(247, 243, 243);
             font-family: Arial, sans-serif;
             border-radius: 5em;
         }

         .navbar ul {
             list-style: none;
             display: flex;
         }

         .navbar ul li {
             margin: 0 10px;
         }

         .navbar ul li a {
             color: rgb(22, 21, 21);
             text-decoration: none;
         }

         .navbar ul li a:hover {
             color: #722929;
         }

         .navbar .user {
             font-weight: bold;
         }
     </style>
     <div class="navbar">
         <div class="shrink-0 flex items-center mx-4">
             <a href="#" class="w-8 my-2"><img class="h-8" src="/images/zou_logo.png" alt="logo"></a>
             <h1 class="mx-4"
                 style="
                    font-family: Arial, sans-serif;
                    font-size: 30px;
                    font-weight:bold;
                    color: rgb(3, 36, 254);
                    text-shadow: 2px 2px 4px #030000;
                    ">
                 Clearn</h1>
         </div>

         <div class="float-right flex">
             @auth
                 <div class="hidden sm:flex sm:items-center sm:ml-6">
                     <a href="#" class="text-sm text-white dark:text-gray-500 mx-5 font-black">Self Regulated
                         Learning</a>

                     <!-- Authentication -->
                     <form method="POST" action="{{ route('logout') }}">
                         @csrf
                         <a :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();"
                             class="font-black block w-full px-4 py-2 text-left text-sm leading-5 text-white cursor-pointer focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out">
                             {{ __('Logout') }}
                         </a>
                     </form>

                 </div>
             @else
                 <div class="topnav flex float-right h-full">
                     <a href="{{ route('login') }}" class="font-black rounded-md px-8 text-black py-2">Login</a>
                     @if (Route::has('register'))
                         <a href="{{ route('register') }}"
                             class="font-black rounded-xl px-8 text-black mx-3 py-2">Register</a>
                     @endif
                 </div>
             @endauth
         </div>
     </div>

     <div id="content" class='float-right px-8' style="width: 100%">
         <div class='progress fixed' style="width: 95%">
             <p id="progress" class='rounded-full h-full'
                 style="width: 0%; font-size: small; font-weight: bold; background-color: #d79a01; text-align: center; color: white;"
                 aria-valuenow="60" aria-valuemin="0" aria-valuemax="100">
                 0%
             </p>
         </div> <br>

         <div class='pb-4'>
             <p class="font-medium text-2xl text-gray-900">The Power of SMART Goals</p>
         </div>

         <div class=" justify-center flex">
             <video id="videoPlayer" controls width="100px" height="50px" src="/Videos/Planning.mp4"
                 style="width: 1500px; height: 500px" />
         </div>

         <div class="bg-white rounded-lg w-full pt-4 ">
             <div class='Progres'>

                 <a href="" download><span
                         class="inline-block bg-blue-700 rounded-full px-8 py-1 text-sm font-semibold text-white mr-2 mb-2">
                         Download tutorial pdf</span></a>
                 <a href='' download><span
                         class="inline-block bg-green-700 rounded-full px-8 py-1 text-sm font-semibold text-white mr-2 mb-2">
                         Download tutorial video</span></a>

                 <form method = "post" action="{{ route('srl.quiz') }}" class="bg-white" style="display: inline">
                     @csrf
                     <input type="hidden" name="tutorial_key" value="{{ 'key' }}">
                     <button id="locked" type= "submit"><span
                             class="inline-block bg-gray-700 rounded-full px-8 py-1 text-sm font-semibold text-white mr-2 mb-2">
                             Take a quiz test </span></button>
                 </form>
             </div>
             <br><br>
         </div>

         <div class=' rounded-full' style="background-color: #785">
             <p id="prog" class='rounded-full h-full'
                 style="width: 20%; font-size: small; font-weight: bold; background-color: #f00; text-align: center; color: white; aria-valuenow="60"
                 aria-valuemin="0" aria-valuemax="100">
                 {{ 20 }}%
             </p>
         </div>

         <div id="notesView" class="bg-white rounded-lg w-full p-8">
             <p class="pl-16 pr-16">
                 Discuss the inevitability of challenges and setbacks when pursuing goals.
                 Equip students with strategies to address these obstacles, such as:
                 Positive self-talk to combat discouragement.
                 Identifying and eliminating distractions.
                 Seeking support from mentors or peers.
                 Having a plan B in case of unforeseen circumstances.
             </p>
         </div>
     </div>
     <script>
         var video = document.getElementById("videoPlayer");
         var video_id = "";

         video.addEventListener("play", function() {
             var currentTime = video.currentTime;
             console.log(currentTime);
             const el = document.getElementById('prog')
             el.style.width = `${currentTime}%`;
             el.textContent = `${Math.round(currentTime)}%`
             $.ajax({
                 type: "POST",
                 url: "",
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
                 url: "",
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
                 url: "",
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
                 url: "",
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

         // window.addEventListener('scroll', () => {
         //     const scrolled = window.scrollY;
         //     const progress = (scrolled / scrollableHeight) * 100;
         //     progressBar.style.width = `${progress}%`;
         //     progressBar.textContent = `${Math.round(progress)}%`;

         //     if (progressBar.style.width >= '100%') {
         //         quizButton.classList.remove('locked');

         //         $.ajax({
         //         type: "POST",
         //         url: "{{ route('notes_progress') }}",
         //         data: {
         //             tutorial_key: video_id,
         //             progress: progress,
         //              _token: '{{ csrf_token() }}'
         //         },
         //         success: function(response) {
         //             console.log(response.message);
         //         },
         //         error: function(error) {
         //             console.log(error);
         //         }
         //     });
         //     }
         // });
     </script>
 </body>

 </html>
