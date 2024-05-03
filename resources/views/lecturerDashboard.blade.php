<x-lecturer-layout>
    <div class='w-5/6 float-right py-16 px-8 mt-8'>

    {{-- <!-- welcome card -->
    <div class="bg-red-600 rounded-lg shadow-md w-full flex-1 px-8 pt-12 pb-16">
      <div class=''>
        <p class="font-medium text-2xl text-gray-200"> C Language Tutorials</p>
        <p class="text-gray-200 py-8">
          Practice what you have learned with interactive exercises in your browser to get personalized learning recommendations to master 
          C programming language and win badges to increase your points. You can also retake assignments to track your progress.
        </p>
      </div>
      <div class='Progres'>
        <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">  Topics uploaded</span>
        <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">{{$usersCount}} Students Enroled</span>
        <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2"> Course</span>
      </div>
    </div> --}}

    <div class="content w-full">
            <div class="topbar w-full">
                <div class="welcome">Welcome to Clearn</div>
            </div>

            <div class="banner">
                <img src="/images/clearn.png" alt="clearn">
                <div class="info">
                    <h2>Learning management system</h2>
                    <p>Notifications</p>
                    <p>
                      This is where notifications go, they are displayed here
                    </p>
                    <div class="buttons">
                      <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">Manage Material</span>
                      <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">Student Assesments</span>
                    </div>
                </div>
            </div>

            <form class="tabs">
                <input type="button" value="{{$usersCount}} Students" class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">
                <input type="button" value="Topics Uploaded" class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">
                <input type="button" value="Courses" class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">
                <input type="button" value="Massages" class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">
                <input type="button" value="Manage Material" class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">
                <input type="button" value="Studens Need Help" class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">
            </form>
            
            
            <div class="students">
              @foreach ($users as $user)
            <form action="" method="post">
                <div class="student rounded-lg shadow-md hover:bg-gray-200 py-4">
                    <span class="font-medium text-2xl text-teal-900 pb-4">{{ $user->name }}  </span>
                    <span class="text-gray-700 text-lg pl-9">    {{$user->registration_number}}</span>
                    <input class="font-medium text-2xl text-teal-900 pb-4" name="quiz"  value="mark" style="display: none">
                    <input class="font-medium text-2xl text-teal-900 pb-4" name="progress" value="progress" style="display: none">
                    <input name = "startTutorial" class='inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2 float-right' type='submit' value='More'>
                </div>
              </form>
              @endforeach
              </div>
              
        </div>


<!--for each student view this infor-->
     {{-- @foreach ($users as $user)
    <form action="" method="post" class="bg-white rounded-md hover:bg-gray-200 overflow-hidden shadow px-4 py-6 mb-8 border border-gray-400">
      @csrf
      <div class=''>
        <span class="font-medium text-2xl text-teal-900 pb-4">{{ $user->name }}  </span>
        <span class="text-gray-700 text-lg pl-9">    {{$user->registration_number}}</span>
        <input class="font-medium text-2xl text-teal-900 pb-4" name="quiz"  value="mark" style="display: none">
        <input class="font-medium text-2xl text-teal-900 pb-4" name="progress" value="progress" style="display: none">
        <p class='py-2'> <mark>overall mark</mark></p>
        <div class='relative w-full pb-4 h-10'>
          <input name = "startTutorial" class='absolute inset-y-0 right-0 px-12 py-2 bg-blue-600 rounded-full text-gray-300 text-lg' type='submit' value='More'>
        </div>
      </div>
    </form> --}}
    
  </div>
</x-lecturer-layout>
