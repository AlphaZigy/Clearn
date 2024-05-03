<x-app-layout>
   
    <div class='w-5/6 float-right py-16 px-8 mt-8'>

        <!-- welcome card -->
        <div class="bg-blue-700 rounded-lg shadow-md w-full px-8 pt-12 pb-8">
            <div class=''>
                <p class="font-medium text-2xl text-gray-200">Welcome back, {{Auth::user()->registration_number}}</p>
                <p class="text-gray-200 py-8">
                    We hope you are doing fine today. You were almost done. 
                    You can pick up from where you left off and continue from there. 
                    All the best in your progress.
                </p>
            </div>
            <div class='Progress'>
                <span
                    class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2"> course completed</span>
                <span
                    class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2"> courses in progress</span>
                <span
                    class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">Badge</span>
            </div>
            <div class='pt-2 pb-8 w-full'>
                <button onclick="window.location.href='{{ route('tutorials') }}';"
                    class="text-sm xl:text-xl text-gray-200 font-semibold px-12 py-2 rounded-full bg-green-500 float-right">Continue</button>
            </div>
        </div>





        <div class='pt-12'>
            <p class='text-xl font-semibold text-gray-800'>Badges</p>
        </div>


       
        <div style="float:left; margin-left:2%; margin-top:3%;">
            <div
                class="bg-white max-w-sm rounded-md hover:bg-gray-200 overflow-hidden shadow border border-gray-400 mb-8 mt-4 w-48 transition duration-500 ease-in-out transform hover:-translate-y-2 hover:scale-105">
                <p class="font-bold text-md text-green-800 pb-4 px-2 py-4">......</p>
                <div class="w-full h-48 mr-4 bg-contain" style="background-image: url(./images/completion2.jpg);"></div>
                <p class='text-center text-xl font-medium text-white bg-blue-500 my-2 mx-2 rounded'> Share </p>
            </div>

        </div>
       <p style="position: absolute;" id='h' class='text-sm font-semibold text-teal-800 py-2'> Get more Badges by
            completing courses and writing quizes</p>

    </div>

        </x-app-layout>
