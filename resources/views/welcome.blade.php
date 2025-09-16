<!DOCTYPE html>
<html lang="en">


<head>
    <link rel="stylesheet" href="/css/allcss.css">
  <style>
    body{
        background-image: url('/images/zougrad.jpg');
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
      font-family: Poppins ExtraBold;
      font-size: 44px;
      color: white;
      text-shadow: 2px 2px 4px #fe0404;
      letter-spacing: 2.5px;
    }

    .banner h2 {
      font-family: Arial, sans-serif;
      font-size: 20px;
      color: white;
      text-shadow: 2px 8px 4px #000;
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
      <a href="{{ route('welcome') }}" class="w-8 my-2"> <img class="h-8" src="images/zou_logo.png" alt="logo"></a>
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
      <div class="hidden sm:flex sm:items-center sm:ml-6">
        <a href="{{ Auth::user()->role == 'student' ? url('/dashboard') : url('/lecturerDashboard') }}" class="text-sm text-gray-700 dark:text-gray-500 mx-5 font-black">Dashboard</a>
        
        <!-- Authentication -->
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <a :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="font-black block w-full px-4 py-2 text-left text-sm leading-5 text-gray-700 cursor-pointer focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out">
            {{ __('Logout') }}
          </a>
        </form>

      </div>
      @else
      <div class="topnav flex float-right h-full">
        <a href="{{ route('login') }}" class="font-black rounded-md px-8 text-black py-2">Login</a>
        @if (Route::has('register'))
        <a href="{{ route('register') }}" class="font-black rounded-xl px-8 text-black mx-3 py-2">Register</a>
        @endif
      </div>
      @endauth
    </div>
  </div>

  <div class="banner">
    <h1>WELCOME TO CLEARN, SELF REGULATORY LEARNING SYSTEM</h1>
    <h2>Clearn allows students to set goals and objectives which will be traced for assessment. It also allows lecturers to upload videos and notes on each and every topic and monitor student's progress</h2>
    
    {{-- <div class="buttons">
      <a href="" class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">Register</a>
      <a href="" class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">Login</a>
    </div> --}}
  </div>
  

  <div class="footer">
    <ul>
      <li><a href="#">Help line</a></li>
      <li><a href="#" style="letter-spacing: 5px;">+263776271930</a></li>
    </ul>
    <div class="report">REPORT PROBLEM</div>
  </div>
</body>
</html>