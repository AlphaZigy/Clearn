{{-- <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Welcome')</title>
        <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="/css/allcss.css">
    </head>
    <body class="antialiased">
        <div class="w-full shadow-xl border-b border-gray-400 z-10 sticky"
            style="
            position: fixed;
            top: 0;
            background-color: white;
            ">
            @if (Route::has('login'))
                <div class="hidden fixed top-0 right-0 px-6 py-4 sm:block w-full">
                    @auth
                    <div class="flex justify-between h-16">
                        <div class="flex">
                            <!-- Logo -->
                        <div class="shrink-0 flex items-center">
                            <a href="{{ route('dashboard') }}" class="w-12 my-2"> <img class="h-8" src="images/zou_logo.png" alt="logo"></a>
                        </div>

                        <!-- Navigation Links -->
                        <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                                {{ __('Clearn') }}
                            </x-nav-link>
                        </div>
                    </div>


                    <!-- Settings Dropdown -->
                    <div class="hidden sm:flex sm:items-center sm:ml-6">

                        <a href="{{ url('/dashboard') }}" class="text-sm text-gray-700 dark:text-gray-500 underline mx-5">Dashboard</a>

                        <div class="topnav flex float-right">
                            <input type="text" name="search_bar" size="16" placeholder="Search" class="border border-gray-500 my-3 rounded-full px-8 bg-gray-100 mr-4">
                        </div>

                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-gray-100 hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                    <div>{{ Auth::user()->name }}</div>

                                    <div class="ml-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile.edit')">
                                    {{ __('Profile') }}
                                </x-dropdown-link>

                                <!-- Authentication -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault();
                                                        this.closest('form').submit();">
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>

                    <!-- Hamburger -->
                    <div class="-mr-2 flex items-center sm:hidden">
                        <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
                            
                <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
                    <div class="pt-2 pb-3 space-y-1">
                        <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('Dashboard') }}
                        </x-responsive-nav-link>
                    </div>

                    <!-- Responsive Settings Options -->
                    <div class="pt-4 pb-1 border-t border-gray-200">
                        <div class="px-4">
                            <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                            <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                        </div>

                        <div class="mt-3 space-y-1">
                            <x-responsive-nav-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-responsive-nav-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-responsive-nav-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-responsive-nav-link>
                            </form>
                        </div>
                    </div>
                </div>
               </div>
               
            @else
            <div class="w-full shadow-xl border-b border-gray-400 z-10 sticky flex">
                    <!-- Wattle logo -->
                    <a href="/" class="w-12 my-2"><img class="h-8" src="images/zou_logo.png" alt="logo"></a>
                    <div class="px- w-full h-full">
                        <p class="text-lg xl:text-xl font-semibold text-blue-900 py-2">CLearn</p>
                    </div>

                    <div class="topnav flex float-right h-full">
                        <a href="{{ route('login') }}" class="bg-blue-700 rounded-xl px-8 text-white py-2">Login</a>

                        @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="bg-blue-700 rounded-xl px-8 text-white mx-3 py-2">Register</a>
                        @endif
                    </div>
            </div><br><br><br><br><br><br>
            <div class="bg-blue-600 rounded-lg shadow-md w-full flex-1 px-8 pt-12 pb-16 sm\:mt-10">
                <div class=''>
                    <p class="font-medium text-2xl text-gray-200">Welcome To Clearn</p>
                    <p class="text-gray-200 py-8">
                    Where you can practice what you have learned with interactive exercises in your browser to get personalized learning recommendations to master 
                    C programming language and win badges to increase your points. You can also retake assignments to track your progress.
                    </p>
                </div>

                <div class='Progres'>
                    <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2"><a href="{{ route('login') }}">Login</a></span>
                    <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2"><a href="{{ route('register') }}">Register</a></span>
                    <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">More</span>
                </div>
               
            </div>

        </div>
            @endauth
        @endif
 
    </body>
</html> --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="/css/allcss.css">
  <style>
    body{
        background-image: url('/images/back.png');
        background-repeat: no-repeat;
        background-size: cover;
        margin: 1.5% 7%;
    }
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    .navbar {
      display: flex;
      flex-direction: row;
      align-items: center;
      justify-content: space-between;
      background-color: #fffefe;
      color: rgb(11, 0, 0);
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

    .banner {
      height: 75vh;
      width: 70%;
      display: flex;
      flex-direction: column;
      align-items: left;
      justify-content: center;
      text-align: left
    }

    .banner h1 {
      font-family: Arial, sans-serif;
      font-size: 44px;
      color: white;
      text-shadow: 2px 2px 4px #000;
    }

    .banner h2 {
      font-family: Arial, sans-serif;
      font-size: 20px;
      color: white;
      text-shadow: 2px 2px 4px #000;
      margin-bottom: 20px;
    }

    .banner .buttons {
      display: flex;
    }

    .banner .buttons button {
      font-family: Arial, sans-serif;
      color: white;
      cursor: pointer;
    }

    .banner .buttons button:first-child {
      background-color: #333;
    }

    .banner .buttons button:last-child {
      background-color: #555;
    }

    .footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background-color: #333;
      color: white;
      font-family: Arial, sans-serif;
      padding: 20px;
    }

    .footer ul {
      list-style: none;
      display: flex;
    }

    .footer ul li {
      margin: 0 10px;
    }

    .footer ul li a {
      color: white;
      text-decoration: none;
    }

    .footer ul li a:hover {
      color: #ccc;
    }

    .footer .report {
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="navbar">
    <div class="shrink-0 flex items-center mx-4">
      <a href="{{ route('dashboard') }}" class="w-8 my-2"> <img class="h-8" src="images/zou_logo.png" alt="logo"></a>
      <h1 class="mx-4" style="
      font-family: Arial, sans-serif;
      font-size: 30px;
      font-weight:bold;
      color: rgb(3, 36, 254);
      text-shadow: 2px 2px 4px #030000;
      ">Clearn</h1>
    </div>

    <div class="float-right flex">
      @auth
      <ul>
        <li><a href="#">Dashboard</a></li>
        <li><a href="#">Logout</a></li>
      </ul>
      @else
      <div class="topnav flex float-right h-full">
        <a href="{{ route('login') }}" class="rounded-md px-8 text-black py-2">Login</a>

        @if (Route::has('register'))
        <a href="{{ route('register') }}" class="rounded-xl px-8 text-black mx-3 py-2">Register</a>
        @endif
      </div>
      @endauth
    </div>
  </div>

  <div class="banner">
    <h1>WELCOME TO CLEARN, SELF REGULATORY LEARNING SYSTEM</h1>
    <h2>Clearn allows students to set goals and objectives which will be traced for assessment. It also allows lecturers to upload videos and notes on each and every topic and monitor student's progress</h2>
    <div class="buttons">
      <button class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">Register</button>
      <button class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">Login</button>
    </div>
  </div>

  <div class="footer">
    <ul>
      <li><a href="#">Assistants</a></li>
      <li><a href="#">Contact Us</a></li>
      <li><a href="#">ZOU</a></li>
    </ul>
    <div class="report">ANY PROBLEM? REPORT TO ADMIN</div>
  </div>
</body>
</html>

