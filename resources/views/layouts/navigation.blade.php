<nav x-data="{ open: false }" 
>
    <!-- Primary Navigation Menu -->
    <div class="w-full shadow-xl border-b border-gray-400 z-10 sticky"
    style="
    position: fixed;
    top: 0;
    background-color: white;
    ">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="w-12 my-2">
                        <img class="h-8" src="images/zou_logo.png" alt="logo">
                    </a>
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
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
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

    <div class='flex fixed w-1/6 bg-blue-900 h-screen z-0 mt-16'>
        <ul class='w-full pt-16'>
            <li class='font-medium text-lg py-2 hover:bg-blue-800 w-full  px-8'><a href="{{ route('dashboard') }}"
                                    class='text-gray-200'> Dashboard </a></li>
            <li class='font-medium text-lg py-2 hover:bg-blue-800 w-full  px-8'><a href="{{ route('progress') }}"
                                    class='text-gray-200'> My progress </a></li>
            <li class='font-medium text-lg mt-8 py-2 hover:bg-blue-800 w-full  px-8'><a href="{{ route('tutorials') }}"
                                    class='text-gray-200'> Tutorials </a></li>
            <li class='font-medium text-lg py-2 hover:bg-blue-800 w-full  px-8'><a href="{{ route('projects') }}"
                                    class='text-gray-200'> Projects </a></li>
            <li class='font-medium text-lg py-2 hover:bg-blue-800 w-full  px-8'><a href="{{ route('assesments') }}"
                                    class='text-gray-200'> Assesment </a></li>
            <li class='font-medium text-lg mt-8 py-2 hover:bg-blue-800 w-full  px-8'><a href="{{ route('livesessions') }}"
                                    class='text-gray-200'> Live sessions </a></li>
        </ul>
    </div>
</nav>


