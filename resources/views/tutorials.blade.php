<x-app-layout>
    <div class='float-right py-16 px-8 mt-8' style="width: 98%">

    <!-- welcome card -->
    <div class="bg-blue-700 rounded-lg shadow-md w-full flex-1 px-8 pt-12 pb-16">
      <div class=''>
        <p class="font-medium text-2xl text-gray-200"> C Language Tutorials</p>
        <p class="text-gray-200 py-8">
          Practice what you have learned with interactive exercises in your browser to get personalized learning recommendations to master 
          C programming language and win badges to increase your points. You can also retake assignments to track your progress.
        </p>
      </div>

      <div class='Progres'>
        <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">{{$uploadedTutorials - $completedTopics->count()}} Topics Pending</span>
        <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">{{$completedTopics->count()}} Completed</span>
        <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">{{$uploadedTutorials}} Topic For You</span>
      </div>
    </div>

    <div class='pt-8 pb-4'>
      <p class='font-semibold text-md'> {{$tutorialsCount}} Tutorials </p>
    </div>
     {{-- {{ dd(var_dump($completedTopics)) }} --}}

   @foreach ($tutorials as $tutorial)
     @php 
      $isCompleted = $completedTopics->contains($tutorial->tutorial_key);
     @endphp

    {{-- {{dd(var_export($isCompleted))}} --}}
    <form action="{{ route('doTutorial') }}" method="post" class="{{$isCompleted ? 'bg-green-200' : 'bg-red-200'}} rounded-md hover:bg-gray-200 overflow-hidden shadow px-4 py-6 mb-8 border border-gray-400">
       @csrf 
      <div class="">
            <div class="font-medium text-2xl text-teal-900 pb-4">
              {{ $tutorial['tutorial_definition'] }}
            </div>
            <input class="font-medium text-2xl text-teal-900 pb-4" name="definition" value="{{ $tutorial['tutorial_definition'] }}" style="display: none">
            <input class="font-medium text-2xl text-teal-900 pb-4" name="key" value="{{ $tutorial['tutorial_key'] }}" style="display: none">
            <input class="font-medium text-2xl text-teal-900 pb-4" name="tutorial_video" value="{{ $tutorial['tutorial_video'] }}" style="display: none">
            <input class="font-medium text-2xl text-teal-900 pb-4" name="id" value="{{ $tutorial['id'] }}" style="display: none">

            <p class="text-gray-700 text-lg">{{ "Expected Time To Coplete: 4hours" }}</p>
            <p class="flex py-2"><span><img src="{{$isCompleted ? '/images/tick.png' : '/images/alert.png'}}" style="height: 25px; width: 25px"></span><span class="px-2">{{ $isCompleted ? "You Completed this Topic" : "Please Complete this Topic" }}</span></p>
            <div class="relative w-full pb-4 h-10">
                <input name="startTutorial" class="absolute inset-y-0 right-0 px-12 py-2 bg-blue-600 rounded-full text-gray-300 text-lg" type="submit" value="Start tutorial">
            </div>
        </div>
    </form>
    @endforeach
  </div>

</x-app-layout>
