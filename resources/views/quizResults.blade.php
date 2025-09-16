<x-app-layout>
  <style>
    ul{
      list-style-type: upper-alpha;
    }
  </style>
  <div class='float-right py-16 px-8' style="width: 98%">
    <p id ="congrats" class='text-2xl font-bold p-8 mt-4 bg-gray-300'>You scored: &nbsp;&nbsp; {{$scores->percentage}}%</p>

    @foreach($questions as $question)
    @php
      foreach ($selectedAnswers as $selectedAnswer) {
       if ($question->id == $selectedAnswer->question_id) {
         $userChoice = $selectedAnswer->answer;
       }
      }
    @endphp
      <div class="bg-gray-20 p-8 mb-6 rounded-lg shadow-sm">
        <p class="text-xl font-medium mb-2">Question {{ $question->id }}: &nbsp; &nbsp; {{ $question->question_text }}</p>
        <ul class="pl-8">
          <li>
            @if($question->first_answer == $question->correct_answer)
              <span class="text-green-600">{{ $question->first_answer }} (Correct Answer)</span>
            @else
              <span class="text-red-600">{{ $question->first_answer }}</span>
            @endif
          </li>
       
          <li>
            @if($question->second_answer == $question->correct_answer)
              <span class="text-green-600">{{ $question->second_answer }} (Correct Answer)</span>
            @else
              <span class="text-red-600">{{ $question->second_answer }}</span>
            @endif
          </li>
       
          <li>
            @if($question->third_answer == $question->correct_answer)
              <span class="text-green-600">{{ $question->third_answer }} (Correct Answer)</span>
            @else
              <span class="text-red-600">{{ $question->third_answer }}</span>
            @endif
          </li>
        
          <li>
            @if($question->fourth_answer == $question->correct_answer)
              <span class="text-green-600">{{ $question->fourth_answer }} (Correct Answer)</span>
            @else
              <span class="text-red-600">{{ $question->fourth_answer }}</span>
            @endif
          </li>
        </ul>
      @if ($userChoice == $question->correct_answer)
         <p class='bg-gray-100 px-8 py-2 font-semibold text-gray-500'>You selected &nbsp; &nbsp; &nbsp; ({{$userChoice}})
          &nbsp; &nbsp; <span class="text-green-600"> ( Correct )</span> 
        </p>
      @else
           <p class='bg-gray-100 px-8 py-4 font-semibold text-red-600'>You selected &nbsp; &nbsp; &nbsp; ({{$userChoice}})
            &nbsp; &nbsp; <span class="text-red-600"> ( Wrong)</span> 
          </p>
      @endif
      </div>
    @endforeach

    <input class='absolute inset-y-0 right-0 px-12 py-2 bg-blue-600 rounded-full text-gray-300 text-lg mr-8'name="nextTutorial" id="nextTutorial" type="submit" style="display:none;" onclick="" value="Next Tutorial">
    <p class='bg-gray-20 font-semibold text-gray-500' style="margin-top: -100px; float: right; margin-right: 50px; color:green; font-weight:700" id='$answNum'></p>
    <p class='bg-gray-20 font-semibold text-gray-500 text-center' style="margin-top: -100px; float: right; margin-right: 50px; color:red; font-weight:700" id=''></p>
  </div>
</x-app-layout>