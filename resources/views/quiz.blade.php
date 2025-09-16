<x-app-layout><br><br>
{{-- {{dd($quizEndTime)}} --}}
      <!-- Body -->
      @php
        $qtn_no = 1;
        $ass_start = 0; 
        $ass_range = 0;
        $ass_title ='';
        $ass_time = 10;
        @endphp

    <div class="modal fade" id="timeUpModal" tabindex="-1" role="dialog" aria-labelledby="timeUpModalLabel">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" id="timeUpModalLabel">Time's Up!</h4>
          </div>
          <div class="modal-body">
            Your quiz time has expired. Please submit your answers.
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
          </div>
        </div>
      </div>
    </div>
    
{{-- {{dd($key)}} --}}
  <form method="POST" action="{{ route('submit.quiz') }}"  class='float-right py-16 px-8' style="width: 98%">
    @csrf
    <div class='flex pb-4'>
      <p class="font-medium text-2xl text-gray-900"> {{$key}} </p>
      <input name="tutorial_key" value="{{$key}}" style="display: none">
      <input class="font-medium text-2xl text-teal-900 pb-4" name="a_start" value="{{$ass_start}}" style="display: none">
      <input class="font-medium text-2xl text-teal-900 pb-4" name="a_range" value="{{$ass_range}}" style="display: none">
      <p class="float-right font-medium text-2xl text-red-700 ml-24" id="countdown"> </p><span class="float-left font-medium text-2xl text-red-700 ml-24">{{$ass_time}} (Minutes)</span>
    </div>
  
    <div class='container border border-gray-400 rounded-md mb-8 w-full'>
      <div class='w-full'>
        @foreach ($questions as $question)
        <div class="bg-white rounded-lg shadow-md w-full flex-1 pt-4 pb-4">
          <div class='px-8'>
            <p id='hll' class="font-medium text-lg text-gray-500">{{$qtn_no}}</p>
            <p class="font-semibold text-gray-700 pt-4 text-2xl">
              {{$question->question_text}}
            </p>
          </div>
          <div class='Answers py-4'>
            <p class='bg-gray-200 px-8 py-4 font-semibold text-gray-500'>Choose the corect answer below:</p>
            <div>
              <div class='px-8 py-4'>
                <div>
                  <span class="mr-2">A</span><input type='checkbox' class='' value='{{$question->first_answer}}' name='{{$question->id}}'> <label>{{$question->first_answer}}</label><br>
                  <span class="mr-2">B</span><input type='checkbox' class='' value='{{$question->second_answer}}' name='{{$question->id}}'> <label>{{$question->second_answer}}</label><br>
                  <span class="mr-2">C</span><input type='checkbox' class='' value='{{$question->third_answer}}' name='{{$question->id}}'> <label>{{$question->third_answer}}</label><br>
                  <span class="mr-2">D</span><input type='checkbox' class='' value='{{$question->fourth_answer}}' name='{{$question->id}}'> <label>{{$question->fourth_answer}}</label><br>
                </div>
              </div>
            </div>
          </div> 
        </div>
        @php
        $qtn_no++
        @endphp
        @endforeach
      </div>
    </div>

    <div class='relative w-full pb-4 h-10'>
      <div>
        </div>
          <input class='absolute inset-y-0 right-0 px-12 py-2 bg-blue-600 rounded-full text-gray-300 text-lg mr-8' id="markbtn" type="submit" value="Submit Answers">
        </div>
      <div class='relative px-8 py-4 font-semibold'> 
    </div>
  </form>

  <script>
        // Set the quiz end time (passed from the controller)
        var quizEndTime = new Date("{{ $quizEndTime->toIso8601String() }}");

        function updateCountdown() {
            var now = new Date().getTime();
            var timeLeft = quizEndTime - now;

            var minutes = Math.floor(timeLeft / (1000 * 60));
            var seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

            document.getElementById("countdown").textContent =
                minutes + "m " + seconds + "s";

            if (timeLeft < 0) {
                $('#timeUpModal').modal('show');
            }
        }

        // Update countdown every second
        setInterval(updateCountdown, 1000);
    </script>

    <script>
      function submitAllAnswers() {
        // Collect the answers from the form
        var answers = {};
        $('input[type="checkbox"]:checked').each(function() {
          answers[$(this).attr('name')] = $(this).val();
        });

        // Send the answers to the server to be graded
        $.ajax({
          type: 'POST',
          url: '{{ route('submit.quiz') }}',
          data: answers,
          headers: {
            "X-CSRF-TOKEN": $('input[name="_token"]').val()
          },
          success: function(data) {
            // Handle the graded answers here
            console.log(data);
          },
          error: function(xhr, status, error) {
            // Handle any errors here
            console.log(xhr.responseText);
          }
        });
      }
    </script>
</x-app-layout>