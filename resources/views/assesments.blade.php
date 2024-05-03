<x-app-layout>

<!-- Body -->
  <div class='w-5/6 float-right pt-16 px-8 mt-8'>

    <!-- welcome card -->
    <div class="bg-indigo-700 rounded-lg shadow-md w-full flex-1 px-8 pt-12 pb-16">
      <div class=''>
        <p class="font-medium text-2xl text-gray-300"> Assesment </p>
        <p class="text-gray-300 py-8">
          Practice what you have learned with interactive exercises in your browser to get personalized learning recommendations to master 
          C programming language and win badges to increase your points. You can also retake assignments to track your progress.
        </p>
      </div>
      <div class='Progres'>
        <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2"> .... assesments completed</span>
        <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2"> .... assesments pending</span>
        <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2"> .... Students Enrolled </span>
      </div>
    </div>



    <form action="QuizPage.php" method="post" class="bg-white rounded-md hover:bg-gray-200 overflow-hidden shadow px-4 py-6 mb-8 border border-gray-400">
      <div class=''>
        <div class="font-medium text-2xl text-teal-900 pb-4"></div>
        <input class="font-medium text-2xl text-teal-900 pb-4" name="t_t" value="" style="display: none">
        <input class="font-medium text-2xl text-teal-900 pb-4" name="a_start" value="" style="display: none">
        <input class="font-medium text-2xl text-teal-900 pb-4" name="a_range" value="" style="display: none">
        <p class="text-gray-700 text-lg">
          ass_description
        </p>
        <p class='py-2'> <mark> ... minutes</mark></p>
        <div class='relative w-full pb-4 h-10'>
          <input class='absolute inset-y-0 right-0 px-12 py-2 bg-blue-600 rounded-full text-gray-300 text-lg' type='submit' value='Start tutorial'>
        </div>
      </div>
    </form>
  </div>

</x-app-layout>