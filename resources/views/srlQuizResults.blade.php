<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Results</title>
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
        ul {
            list-style-type: upper-alpha;
        }
    </style>

    <style>
        .locked {
            pointer-events: none;
            opacity: 0.5;
        }

        .navbar {
            margin-top: 1px;
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            background-color: #014549;
            color: rgb(247, 243, 243);
            font-family: Arial, sans-serif;
            border-radius: 5em;
            position: fixed;
            width: 100%;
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

    <div class=' mt-8'>
        <p id="congrats" class='text-2xl font-bold p-8 mt-4 bg-gray-300'>You scored: &nbsp;&nbsp; {{ $percentage }}%
        </p>

        @foreach ($questions as $index => $question)
            @php
                $userChoice = $selectedAnswers[$index];
            @endphp
            <div class="bg-gray-20 p-8 mb-2 rounded-lg shadow-sm">
                <p class="text-xl font-medium mb-2">Question {{ $index + 1 }}: &nbsp; &nbsp;
                    {{ $question['question'] }}</p>
                <ul class="pl-8">
                    @foreach ($question['answers'] as $answer)
                        <li>
                            @if ($answer['correct'])
                                <span class="text-green-600">{{ $answer['text'] }} (Correct Answer)</span>
                            @else
                                <span class="text-red-600">{{ $answer['text'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
                @if ($userChoice == $question['answers'][array_search(true, array_column($question['answers'], 'correct'))]['text'])
                    <p class='bg-gray-100 px-8 py-2 font-semibold text-gray-500'>You selected &nbsp; &nbsp; &nbsp;
                        ({{ $userChoice }})
                        &nbsp; &nbsp; <span class="text-green-600"> ( Correct )</span>
                    </p>
                @else
                    <p class='bg-gray-100 px-8 py-4 font-semibold text-red-600'>You selected &nbsp; &nbsp; &nbsp;
                        ({{ $userChoice }})
                        &nbsp; &nbsp; <span class="text-red-600"> ( Wrong)</span>
                    </p>
                @endif
            </div>
        @endforeach

        <form action="{{route('goals')}}" method="get">
            <div class='relative w-full pb-4 h-10 mb-12'>
                <input class='absolute inset-y-0 right-0 px-12 py-2 bg-blue-600 rounded-full text-gray-300 text-lg mr-8'
                    id="markbtn" type="submit" value="Submit Answers">
            </div>
        </form>
    </div>
</body>

</html>
