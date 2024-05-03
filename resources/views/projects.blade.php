<x-app-layout>

    <!-- Body -->
  <div class='w-5/6 float-right py-16 px-8 mt-8'>

    <!-- welcome card -->
    <div class="bg-green-700 rounded-lg shadow-md w-full flex-1 px-8 pt-12 pb-16">
      <div class=''>
        <p class="font-medium text-2xl text-gray-300"> Projects </p>
        <p class="text-gray-300 py-8">
          More and more jobs are requiring tech skills, like coding and design. Want to break into a new kind of job—or simply level up your current
          career? Enroll in Treehouse courses and make it happen.
        </p>
      </div>
      <div class='Progres'>
        <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2"> 2 Courses</span>
        <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2"> 29 Videos</span>
        <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2"> 123+ Students Enrolled </span>
      </div>
    </div>

    <div class='pt-8 pb-4'>
      <p class='font-semibold text-md'> 3 New projects </p>
    </div>

    <form action="Tutorial.php" method="post" class="bg-white rounded-md hover:bg-gray-200 overflow-hidden shadow px-4 py-6 mb-8 border border-gray-400">
      <div class=''>
        <div class="font-medium text-2xl text-teal-900 pb-4"></div>
        <input class="font-medium text-2xl text-teal-900 pb-4" name="t_t" value="" style="display: none;"/>
        <p class="text-gray-700 text-lg">
          Description here
        </p>
        <p class='py-2'> <mark> .... minutes</mark></p>
        <input class="font-medium text-2xl text-teal-900 pb-4" name="t_t" value="" style="display: none;"/>
        <input class="font-medium text-2xl text-teal-900 pb-4" name="t_video" value="" style="display: none;"/>
        <input class="font-medium text-2xl text-teal-900 pb-4" name="t_document" value="" style="display: none;"/>
        <div class='relative w-full pb-4 h-10'>
        <input class='absolute inset-y-0 right-0 px-12 py-2 bg-blue-600 rounded-full text-gray-300 text-lg' type='submit' value='Start tutorial'>
        </div>
      </div>
    </form>
  </div>
</x-app-layout>