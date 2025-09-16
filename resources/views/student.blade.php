<x-lecturer-layout>
   {{-- {{dd(print($tutorials))}} --}}
  <div class='float-right py-16 px-8 mt-8' style="width: 98%">
        <div class="bg-green-700 rounded-lg shadow-md w-full flex-1 px-8 pt-12 pb-16">
          <div class="flex">
            <div>
              <img src="/images/Gray profile icon.png" alt="user" style="height:10em; width:10em">
            </div>

            <div class='pt-4'>
              <p class="font-medium text-2xl text-gray-300 font-black"> {{$studentData->name}} </p>
              <p class="text-gray-300 text-lg"><span class="pr-4">Registration Number:</span><span>{{$studentData->registration_number}}</span></p>
              <p class="text-gray-300 text-lg"><span class="pr-24">Proficiency:  </span><span>{{$goals->proficiency??null}}</span></p>
              <p class="text-gray-300 text-xs"><span class="">Joined: </span><span>{{$studentData->created_at->diffForHumans()}}</span></p>
            </div>
          </div>
          <div class='Progres'>
            <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">{{$completedTutorials->count()}} Tutorials Completed</span>
            <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">Preferred Study Time: {{$goals->studytime??null}} Hours</span>
            <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">Prefered Login Time: {{$goals->preferredtime??null}}</span>
          </div>
        </div>

      <div class="bg-white rounded-md hover:bg-gray-200 overflow-hidden shadow px-4 py-6 mb-2 border border-gray-400 flex justify-between mt-2">
        @if ($scores)
      <div style="width:50%" class="pr-8">
        <p class="text-gray-700 text-lg">Quiz</p>
        <div class='bg-gray-400 w-full h-4 rounded-full'>
            <div class='rounded-full h-full ' style="color: white; background:{{$scores->quiz_progress>50?'green':'red'}}; text-align: center; font-size: 10px; width: {{$scores->quiz_progress}}%"> 
              {{$scores->quiz_progress}}% 
            </div>
          </div><br>
          
          <p class="text-gray-700 text-lg">Video</p>
          <div class='bg-gray-400 w-full h-4 rounded-full'>
            <div class='rounded-full h-full ' style="color: white; background:{{$scores->video_progress>50?'green':'#8e0303'}}; text-align: center; font-size: 10px; width: {{$scores->video_progress}}%"> 
              {{$scores->video_progress}}% 
            </div>
          </div><br>

          <p class="text-gray-700 text-lg">Notes</p>
          <div class='bg-gray-400 w-full h-4 rounded-full'>
            <div class='rounded-full h-full ' style="color: white; background: {{$scores->notes_progress>50?'green':'#8e0303'}}; text-align: center; font-size: 10px; width: {{$scores->notes_progress}}%"> 
              {{$scores->notes_progress}}% 
            </div>
          </div><br>

          <p class="text-gray-700 text-lg">Infomation Seeking</p>
          <div class='bg-gray-400 w-full h-4 rounded-full'>
            <div class='rounded-full h-full ' style="color: white; background: {{$scores->info_seeking_progress>50?'green':'#8e0303'}}; text-align: center; font-size: 10px; width: {{$scores->info_seeking_progress}}%"> 
              {{$scores->info_seeking_progress}}% 
            </div>
          </div>
      </div>
        @else
          <div style="width:40%" class="pr-8">
        <p class="text-gray-700 text-lg">Quiz</p>
        <div class='bg-gray-400 w-full h-4 rounded-full'>
            <div class='rounded-full h-full ' style="color: black; background:white; text-align: center; font-size: small; width: 100%"> 
              {{0}}% 
            </div>
          </div><br>
          
          <p class="text-gray-700 text-lg">Video</p>
          <div class='bg-gray-400 w-full h-4 rounded-full'>
            <div clas*s='rounded-full h-full ' style="color: black; background:white; text-align: center; font-size: small; width: 100%"> 
              {{0}}% 
            </div>
          </div><br>

          <p class="text-gray-700 text-lg">Notes</p>
          <div class='bg-gray-400 w-full h-4 rounded-full'>
            <div class='rounded-full h-full ' style="color: black; background:white; text-align: center; font-size: small; width: 100%"> 
              {{0}}% 
            </div>
          </div><br>

          <p class="text-gray-700 text-lg">Infomation Seeking</p>
          <div class='bg-gray-400 w-full h-4 rounded-full'>
            <div class='rounded-full h-full' style="color: black; background:white; text-align: center; font-size: small; width: 100%"> 
              {{0}}% 
            </div>
          </div>
      </div>
        @endif

        {{-- tutorial progress --}}
        <div style="width: 40%; border-left: 5px solid black" class="px-8">
          @foreach ($tutorials as $tutorial)
            <li class="text-gray-700 text-lg list-decimal">{{$tutorial->tutorial_definition}}</li>
          @endforeach
        </div>

        <div style="width: 20%">
              @foreach ($tutorials as $tutorial)
                @php
                  $percentage = 0;
                  $isCompleted = $completedTutorials->pluck('tutorial_key')->contains($tutorial->tutorial_key);

                  foreach ($completedTutorials as $key) {
                    if ($key->tutorial_key == $tutorial->tutorial_key) {
                      $percentage = $key->percentage;
                    }
                  }
                @endphp
                <p class="text-gray-700 text-lg ">{{$isCompleted? $percentage : 0}}%</p>
              @endforeach
        </div>
      </div>
       
      <div class="bg-gray-200 rounded-md hover:bg-gray-200 overflow-hidden shadow px-4 py-2 border border-gray-400">
        <p class="text-gray-700 text-lg font-black mt-0" style="text-align: center">{{$studentData->name}}'s Goals</p>

        <div class="flex justify-around p-2">

          @if ($objectivesArray)
            @for($i=0; $i<$objectiveCount; $i++ )
             <div>
              <p class="text-gray-700 text-lg">To learn {{$objectivesArray[$i]}}</p>
              <div class='bg-gray-400 w-full h-4 rounded-full'>
                <div class='rounded-full h-full ' style="color: white; background:green; text-align: center; font-size: 10px; width:{{$objectiveProgress[$i]}}%"> 
                  {{$objectiveProgress[$i]}}%
                </div>
              </div>
             </div>
            @endfor
          @endif
          </div>
      </div>
  </div>
</x-lecturer-layout>