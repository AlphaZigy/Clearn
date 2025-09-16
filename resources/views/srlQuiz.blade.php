<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRL Quiz</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="/css/fontsBuny.css" rel="stylesheet" />
    <link rel="stylesheet" href="/css/allcss.css">
    <link rel="stylesheet" href="{{ asset('/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="/css/bootstrapcdn-font-awesome.css">
    <link rel="stylesheet" href="/css/googleapis.css">
    <link rel="stylesheet" href="/fontawesome-free-6.4.0-web/css/all.css">
    <link rel="stylesheet" href="/fontawesome-free-6.4.0-web/css/fontawesome.css">
    <link rel="stylesheet" href="/fontawesome-free-6.4.0-web/css/regular.css">
    <link rel="stylesheet" href="/fontawesome-free-6.4.0-web/css/solid.css">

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
</head>

<body>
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

    <div class="mt-5 pl-2" style="width: 100%">
        <h1>Self-Regulated Learning Quiz</h1>
        <p>Complete the quiz before the timer ends. Good luck!</p>

        <form method="POST" action="{{ route('srlquizResults') }}" class='' style="width: 90%">
            @csrf
            <div class='flex pb-4'>
                <p class="font-medium text-2xl text-gray-900">{{ $key }}</p>
                <input name="tutorial_key" value="{{ $key }}" type="hidden">
                <input name="a_start" value="{{ $ass_start }}" type="hidden">
                <input name="a_range" value="{{ $ass_range }}" type="hidden">
                <p class="float-right font-medium text-2xl text-red-700 ml-24" id="countdown"></p>
                <span class="float-left font-medium text-2xl text-red-700 ml-24">{{ $ass_time }} (Minutes)</span>
            </div>

            <div class=' border border-gray-400 rounded-md w-full'>
                <div class='w-full'>
                    @foreach ($questions as $index => $question)
                        <div class="bg-white rounded-lg shadow-md w-full flex-1 pt-1 pb-1">
                            <div class='px-8'>
                                <p class="font-semibold text-gray-700 pt-4 text-2xl">
                                    {{ $question['question'] }}
                                </p>
                            </div>
                            <div class='Answers py-4'>
                                <p class='bg-gray-200 px-8 font-semibold text-gray-500'>Choose the correct answer below:
                                </p>
                                <div class='px-8 py-4'>
                                    @foreach ($question['answers'] as $answerIndex => $answer)
                                        <div>
                                            <span class="mr-2">{{ chr(65 + $answerIndex) }}</span>
                                            <input type='radio' class='' value='{{ $answer['text'] }}'
                                                name='answers[{{ $index }}]'
                                                id="q{{ $index }}_{{ $answerIndex }}">
                                            <label
                                                for="q{{ $index }}_{{ $answerIndex }}">{{ $answer['text'] }}</label><br>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class='relative w-full pb-4 h-10'>
                <input class='absolute inset-y-0 right-0 px-12 py-2 bg-blue-600 rounded-full text-gray-300 text-lg mr-8'
                    id="markbtn" type="submit" value="Submit Answers">
            </div>
        </form>
    </div>

    <div class="modal fade" id="timeUpModal" tabindex="-1" role="dialog" aria-labelledby="timeUpModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="timeUpModalLabel">Time's Up!</h4>
                </div>
                <div class="modal-body">
                    Your quiz time has expired. Please submit your answers.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Set the quiz end time (passed from the controller)
        var quizEndTime = new Date("{{ $quizEndTime->toIso8601String() }}");

        function updateCountdown() {
            var now = new Date().getTime();
            var timeLeft = quizEndTime - now;

            var minutes = Math.floor(timeLeft / (1000 * 60));
            var seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

            document.getElementById("countdown").textContent =
                minutes + "m " + seconds + "s";

            if (timeLeft < 0) {
                $('#timeUpModal').modal('show');
                document.querySelector('form').submit();
            }
        }

        // Update countdown every second
        setInterval(updateCountdown, 1000);
    </script>
</body>

</html>
