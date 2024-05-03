<x-app-layout><br><br>

      <!-- Body -->
  <form  method="POST" id="quizForm" action="Tutorial.php" class='w-5/6 float-right py-16 px-8'>

    <div class='flex pb-4'>
      <p class="font-medium text-2xl text-gray-900"> {{'...'}} </p>
      <input name="t_t" value="$ass_title" style="display: none">
      <input class="font-medium text-2xl text-teal-900 pb-4" name="a_start" value="$ass_start" style="display: none">
      <input class="font-medium text-2xl text-teal-900 pb-4" name="a_range" value="$ass_range" style="display: none">
      <p class="float-right font-medium text-2xl text-red-700 ml-24" id="timeP"> ass_time*60  </p><span class="float-left font-medium text-2xl text-red-700 ml-24">ass_time  (Minutes)</span>
    </div>

    <!-- Question card -->
    <div class='container border border-gray-400 rounded-md mb-8'>
      
      <div class='w-full'>
        <!-- For each -->
        <div class="bg-white rounded-lg shadow-md w-full flex-1 pt-4 pb-4">
          <div class='px-8'>
            <p id='hll' class="font-medium text-lg text-gray-500"> Question qtn_no</p>
            <p class="font-semibold text-gray-700 pt-4 text-2xl">
              qtn
            </p>
          </div>
          <div class='Answers py-4'>
            <p class='bg-gray-200 px-8 py-4 font-semibold text-gray-500'>Choose the corect answer below:</p>
            <!-- For -->
            <div>
              <div class='px-8 py-4' name="qtn" type="submit" value="Submit answer">
                <div>
                  <span class="mr-2">A</span><input type='radio' class='' name='$answNum' value='A'> <label> qtn_a</label><br>
                  <span class="mr-2">B</span><input type='radio' class='' name='$answNum' value='B'> <label> qtn_b </label><br>
                  <span class="mr-2">C</span><input type='radio' class='' name='$answNum' value='C'> <label> $qtn_c </label><br>
                  <span class="mr-2">D</span><input type='radio' class='' name='$answNum' value='D'> <label> $qtn_d </label><br>
                </div>
              </div>
              <p class='bg-gray-20 font-semibold text-gray-500' style="margin-top: -100px; float: right; margin-right: 50px; color:green; font-weight:700" id='$answNum'></p>
              <p class='bg-gray-20 font-semibold text-gray-500 text-center' style="margin-top: -100px; float: right; margin-right: 50px; color:red; font-weight:700" id='$answNum></p>
              <hr>
            </div>
          </div> 
        </div>
      </div>
    </div>

    <div class='relative w-full pb-4 h-10'>
      <div>
      </div>
      <input class='absolute inset-y-0 right-0 px-12 py-2 bg-blue-600 rounded-full text-gray-300 text-lg mr-8' id="markbtn" name="mark" type="button" onclick="markFunction()" value="Submit answer">
      <input class='absolute  inset-y-0 right-0 px-12 py-2 bg-blue-600 rounded-full text-gray-300 text-lg mr-8' id="retrybtn" type="button" style="display:none;" onclick="retryFunction()" value="Retry">
      <input class='absolute inset-y-0 right-0 px-12 py-2 bg-blue-600 rounded-full text-gray-300 text-lg mr-8'name="nextTutorial" id="nextTutorial" type="submit" style="display:none;" onclick="" value="Next Tutorial">
      
      
      
      <input class="font-medium text-2xl text-teal-900 pb-4" name="t_t" value="$tutorial_def" style="display: none">
       <input class="font-medium text-2xl text-teal-900 pb-4" name="t_key" value="$ass_keyNex" style="display: none">
       <input class="font-medium text-2xl text-teal-900 pb-4" name="t_des" value="$tutorial_des" style="display: none">
       <input class="font-medium text-2xl text-teal-900 pb-4" name="t_doc" value="$tutorial_doc" style="display: none">
       <input class="font-medium text-2xl text-teal-900 pb-4" name="t_video" value="$tutorial_video" style="display: none">
    </div>
    <div class='relative px-8 py-4 font-semibold'> 
      
      <p id ="congrats" class='text-2xl font-medium' style="text-align: center;"></p>
      <p id = "markp" class='text-2xl font-medium' style="text-align: center;"></p>
      <p id="tryagain" class='text-2xl font-medium' style="text-align: center;"></p>
      </div>
  </form>

</x-app-layout>