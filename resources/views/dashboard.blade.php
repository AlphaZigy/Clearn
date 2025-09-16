<x-app-layout>

    <div class='float-right py-16 px-8 mt-8' style="width: 98%">

        <!-- welcome card -->
        <div class="bg-blue-700 rounded-lg shadow-md w-full px-8 pt-12 pb-8">
            <div class=''>
                
                   @if (!$inProgress)
                    @if ($hasLogins->count() != 1)
                    <p class="font-medium text-2xl text-gray-200">Welcome back, {{Auth::user()->name}}</p>
                    <p class="text-gray-200 py-8">
                        We hope you are doing fine today. You can start your learning by clicking the start button. Earn badges by completing the topics.
                        All the best in your progress.
                    </p>
                    @else
                    <p class="font-medium text-2xl text-gray-200">Welcome to Clean, {{Auth::user()->name}} it's your first day</p>
                    <p class="text-gray-200 py-8">
                        We hope you are doing fine today. You can start your learning by clicking the start button. 
                        All the best in your progress.
                    </p>
                    @endif   
                   @else
                   <p class="font-medium text-2xl text-gray-200">Welcome back, {{Auth::user()->registration_number}}</p>
                   <p class="text-gray-200 py-8">
                    We hope you are doing fine today. You were almost done. 
                    You can pick up from where you left off and continue from there, just click continue button. 
                    All the best in your progress.
                   </p>
                   @endif
            </div>
            <div class='Progress'>
                <span
                    class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">{{$tutorials ? $tutorials->count() : 0}} Topics completed</span>
                <span
                    class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">{{$inProgress}} Topics in progress</span>
                <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">
                    <a href="#badges"> {{$tutorials ?$tutorials->count() : 0}} Badges </a>
                </span>
            </div>
            <div class='pt-2 pb-8 w-full'>
                <button onclick="window.location.href='{{ route('tutorials') }}';"
                    class="text-sm xl:text-xl text-gray-200 font-semibold px-12 py-2 rounded-full bg-green-500 float-right">@if ($hasLogins->count() != 1)
                        Continue
                    @else
                        Start
                    @endif</button>
            </div>
        </div>

       <div class="flex space-around mt-16" style="float:left; margin-left:1%; flex-direction:column">
        <p class='text-xl font-semibold text-gray-800'>Badges</p>
        <p id='h' class='text-sm font-semibold text-teal-800'> 
            {{ !empty($tutorials) && $tutorials->count() == 10 ? 'Congratulations you have earned all '.$tutorials->count().' badges' : 'Get more Badges by completing courses and writing quizes' }}
        </p>
        <div class="flex flex-row justify-around flex-wrap">
            @if(!empty($tutorials))
                @foreach($tutorialNames as $tutorial)
                    <div
                        class="bg-white max-w-sm rounded-md hover:bg-gray-200 overflow-hidden shadow border border-gray-400 mt-4 w-48 transition duration-500 ease-in-out transform hover:-translate-y-2 hover:scale-105">
                        <p class="font-bold text-md text-green-800 px-2">{{$tutorial}}</p>
                        <div class="w-full h-48 mr-2 bg-contain" style="background-image: url(./images/completion2.jpg);"></div>
                        <p class='text-center text-xl font-medium text-white bg-blue-500 my-2 mx-2 rounded'> Completed </p>
                    </div>
                @endforeach
            @else
            <div id="badges" class="bg-white p-4 rounded-md shadow">
                <p class="text-center text-xl font-medium text-gray-600">
                    You do not have any badges yet, Please complete tutorials to get bages!
                </p>
            </div>
            @endif
        </div>
          
        </div>
    </div>
</x-app-layout>
