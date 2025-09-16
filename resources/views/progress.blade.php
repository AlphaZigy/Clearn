<x-app-layout>   

  <div class="float-right py-16 px-8 mt-8" style="width: 98%; overflow-x:hidden;">

    <!-- welcome card -->
    <div class='bg-orange-500 rounded-md shadow-md w-full pt-12 pb-0'>
        <div class='px-8'>
            <p class='font-medium text-2xl text-white'>My progress</p>
            <p class='py-8' style="color: white"> Don’t compare your progress to that of others. We need our own time to travel our own distance. Work hard for you and your own goals. 
              Make measurable progress in reasonable time and earn badges.</p>
            <div class='Progress pb-4'>
              <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">{{$badges}} Courses completed</span>
              <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">{{$inProgress}} Courses in progress</span>
              <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">{{$badges}} Badges</span>
            </div>
          </div>
          <a href="{{route('tutorials')}}">
            <div class=' flex bg-green-500 h-16 rounded-b-md items-center'>
              <p class='flex-1 w-full text-center text-2xl font-medium text-gray-900'> 
                {{empty($progress) ? "Please Do Your Tutorials" : "Keep making progress" }}
              </p>
            </div>
          </a>
    </div>

    <form action="{{route('tutorials')}}" method="POST">
      @csrf
        <div class='mt-8 w-full'>
          <p class="flex-1 w-full text-center font-medium text-gray-900">Overal SRL Progress</p>
            @if(!empty($progress))
            @php
              $srlprogress = number_format(($progress->quiz_progress + $progress->video_progress + $progress->info_seeking_progress + $progress->notes_progress)/4, 2);
              
              $color = $srlprogress>50 ? 'green' : 'red';
            @endphp

            <div class='bg-gray-400 w-full h-4 rounded-full'>
              <div class='rounded-full h-full' style="color: white; background: {{$color}}; text-align: center; font-size: small; width: {{$srlprogress}}%"> 
                {{$srlprogress}}% 
              </div>
            </div><br><br>
            <div class='relative cursor-pointer w-full pb-4 h-10'>
            <input name = "" class='absolute cursor-pointer inset-y-0 right-0 px-12 py-2 bg-blue-600 rounded-full text-gray-300 text-lg' type='submit' value='Continue'>
          </div>
        </div>
      </form>
       <div style="max-width: 100%">
           <div class="flex flex-row mt-4" style="justify-content: space-around; width: 100%; height: auto">
            
              <div class="col-sm-7 pt-6">
                <div>
                  <canvas id="progressChart" style="max-width: 70%; max-height:auto;"></canvas>
                </div>
                <div id="analysis">
                  <h3 class="font-bold text-black-700 text-lg uppercase underline">Analysis</h3>
                  <p class="text-gray-600 font-bold"><span class="statstitle ">Total Time Spent:</span> <span id="totalTimeSpent"></span></p>
                  <p class="text-gray-600 font-bold"><span class="statstitle">Expected Total Time (for previous 7 days):</span> <span id="expectedTotalTime"></span></p>
                  <p class="text-gray-600 font-bold"><span class="statstitle">Deviation from Goal:</span></p>
                  <ul class="text-gray-600 font-bold" id="deviationList"></ul>
                </div>
            </div>
          

          <div class="col-md-7 pt-6">
              <div>
                  <canvas id="punctualityChart" style="max-width: 70%; max-height:auto;"></canvas>
                </div>
                <div>
                  <h3 class="font-bold text-black-700 text-lg uppercase underline">Analysis</h3>
                  <p style="overflow-wrap: break-word; max-width: 70%" class="text-gray-600 font-bold"><span class="positive" id="punctualityAnalysis"></span></p>
                </div>
              </div>
          </div>

          <div class="flex flex-row mt-4" style="justify-content: space-around; width: 100%; height: auto">
             <div class="col-md-7 pt-6">
                <div>
                  <canvas id="progressAnalysis" style="max-width: 70%; height:auto;"></canvas>
                </div>
                  <div id="analysis">
                      <h3 class="font-bold text-black-700 text-lg uppercase underline">Analysis</h3>
                      <p style="overflow-wrap: break-word; max-width: 70%" class="text-gray-600 font-bold"><span id="externalLinkComment"></span></p> 
                  </div>
              </div>

                <div class="col-md-7 pt-6">
                    <div>
                      <canvas id="pieChart" style="max-width: 70%; height:auto;"></canvas>
                    </div>
                    <div id="analysis">
                        <h3 class="font-bold text-black-700 text-lg uppercase underline">Analysis</h3>
                        <ul id="objectiveAnalysis" style="overflow-wrap: break-word; max-width: 70%" class="text-gray-600 font-bold"></ul> 
                    </div>
                </div>
            </div>
       </div>
          @endif
        </div>
       

      <script>
        const punctuality = [];
        const dates = []; 
        const timesSpent = []; 
        const goaltime = []; 

          $.ajax({
            url: "{{route('user-logins')}}",
            method: 'POST',
            data: {
              _token: '{{ csrf_token() }}'
            },
            success: function(response) {
              const data = JSON.parse(response);
              const allDates = data.dates;
              const allTimesSpents = data.timeSpent
              
              const dates = allDates.slice(-8, allDates.length-1);
              const timesSpent = allTimesSpents.slice(-8, allDates.length-1);
              const punctuality = data.punctuality.slice(-8, allDates.length-1);
              const expectedTimePerDay = (<?php echo $goals->studytime?>)*60;
              for(var i = 0; i < dates.length; i++ ){
                goaltime.push(expectedTimePerDay);
              }

              const averageTimeSpent = timesSpent.reduce((total, time) => total + time, 0)/timesSpent.length;
              const totalTimeSpent = timesSpent.reduce((total, time) => total + time, 0);
              const deviationFromGoal = timesSpent.map((time, index) => time - goaltime[index]);
              const expectedTotalTime = dates.length*expectedTimePerDay;

              document.getElementById('totalTimeSpent').textContent = totalTimeSpent.toFixed(2) + ' minutes';
              document.getElementById('expectedTotalTime').textContent = expectedTotalTime;
              deviationFromGoal.forEach((deviation, index) => {
                const deviationElement = document.createElement('li');
                deviationElement.textContent = `Deviation on ${dates[index]}: ${deviation.toFixed(2)} minutes`;
                
                if (deviation === 0) {
                  deviationElement.classList.add('neutral');
                  deviationElement.textContent += ' (On track)';
                } else if (deviation < 0) {
                  deviationElement.classList.add('negative');
                  deviationElement.textContent += ' (Falling short)';
                } else {
                  deviationElement.classList.add('positive');
                  deviationElement.textContent += ' (Exceeding goal)';
                }
                
                document.getElementById('deviationList').appendChild(deviationElement);
              });

              const ctx = document.getElementById('progressChart').getContext('2d');
              const progressChart = new Chart(ctx, {
                type: 'line',
                data: {
                  labels: dates, 
                  datasets: [{
                    label: 'Time Spent- while Learning per day',
                    data: timesSpent, 
                    backgroundColor: [
                      'rgba(255, 200, 0, 0.5)', 
                      'rgba(200, 240, 0, 0.5)',
                      'rgba(25, 0, 240, 0.5)',
                      'rgba(255, 220, 20, 0.5)',
                      'rgba(235, 240, 0, 0.5)'
                  ], 
                    fill: 'origin', 
                    borderColor: 'rgba(0, 123, 255, 1)', 
                    borderWidth: 1 
                  },
                  {
                label: 'Time expected per day',
                data: goaltime,
                backgroundColor: 'rgba(0, 255, 0, 0.5)', 
                borderColor: 'rgba(0, 0, 255, 1)',
                borderWidth: 1,
                fill: '-1' 
              }]
                },
                options: {
                  responsive: true,
                  title:{
                    display: true,
                    text: 'Time Spent Analysis Against Goal Set',
                    fontSize:25,
                  },
                  scales: {
                    y: {
                      beginAtZero: true 
                    }
                  },
                  animation: {
                    duration: 3000,
                    easing: "easeInOutQuad"
                  },
                  legend: {
                    position: "bottom",
                    labels: {
                    fontSize: 14,
                  },
                },
                }
              });

              // Punctuality chart
              console.log(punctuality);
              const totalDays = dates.length;
              const totalEarly = punctuality.filter(value => value === 1).length;
              const totalLate = totalDays - totalEarly;
              const percentageEarly = (totalEarly / totalDays) * 100;
              const percentageLate = (totalLate / totalDays) * 100;
              var comments;
              if(percentageEarly >= 0 && percentageEarly < 30 ){
                comments = "Work more on imporving yourself on being punctual!";
              }
              else if(percentageEarly > 30 && percentageEarly < 50){
                comments = "Keep on Improving on your punctuality!";
              }
              else if(percentageEarly >= 50 && percentageEarly <= 70){
                comments = "You are doing better, keep on improving on being punctual!";
              }
              else if(percentageEarly > 70 && percentageEarly <= 100){
                comments = "Keep up the good work on being punctual!";
              }
              const analysis = `Out of ${totalDays} days, you were early for ${totalEarly} days (${percentageEarly.toFixed(2)}%) and late for ${totalLate} days (${percentageLate.toFixed(2)}%).${comments}`;

              
              const analysisElement = document.getElementById('punctualityAnalysis');
              analysisElement.textContent = analysis;
              const punctualityChart = new Chart(document.getElementById('punctualityChart'), {
                type: 'bar',
                data: {
                  labels: dates,
                  datasets: [
                    {
                      label: 'Punctuality',
                      data: punctuality.map(value => value + 1),
                      backgroundColor: punctuality.map(value => value === 0 ? '#FF5A5A' : '#2ecc71'),
                      borderColor: 'transparent',
                      borderWidth: 0,
                      barThickness: 40,
                    },
                  ],
                },
                options: {
                  title: {
                        display: true,
                        text: "Self Monitoring / Discipline",
                        fontSize:25,
                      },
                  responsive: true,
                  indexAxis: 'x',
                  scales: {
                    y: {
                      ticks: {
                        callback: function(value, index, ticks) {
                          if (value === 0) {
                            return 'Late';
                          } else if (value === 1) {
                            return 'Early';
                          }
                        }
                      }
                    }
                  },
                  legend: {
                    position: "bottom",
                    labels: {
                      fontSize: 14,
                    },
                  },
                  plugins: {
                    legend: {
                      display: false,
                      position: "bottom",
                    },
                  },
                  animation: {
                    duration: 0,
                  }
                }
              });
            },
              error: function(err) {
                console.log(err);
              }
          });

           //Showing the progress for user objectives
            const objectivesArray = '<?php echo implode(",", $objectivesArray); ?>';
            const objectiveProgress = [<?php echo implode(',', $objectiveProgress); ?>];
            const xValue = objectivesArray.split(',');
            const yValue = objectiveProgress;
            const pieColors = ["#e1ff00", "#ffae00","#09bb09","#ff0055", "#cc00ff", "#0088ff" ];
            const objectiveAnalysis = document.getElementById('objectiveAnalysis');
            var objectivesComment;

            for (let index = 0; index < xValue.length; index++) {
              
              const listElement = document.createElement('li');

              if (objectiveProgress[index] == 0) {
               listElement.textContent = `You need to look on "${xValue[index]}" objective, You havent done anything yet!`;
              }
              else if(objectiveProgress <= 50 && objectiveProgress > 0){
                listElement.textContent = `Your perfomance on "${xValue[index]}" is below average!`;
              }
               else if(objectiveProgress <= 79 && objectiveProgress > 50){
               listElement.textContent = `Your perfomance on "${xValue[index]}" is better but you should improve!`;
              }
              else{
                listElement.textContent = `Your perfomance on "${xValue[index]}" is excellent!`;
              }
              
              objectiveAnalysis.appendChild(listElement); 
            }

            const pieChart = new Chart("pieChart", {
              type: "pie",
              data: {
                labels: xValue,
                datasets: [{
                  backgroundColor: pieColors,
                  data: yValue,
                }]
              },
              options: {
                title: {
                  display: true,
                  text: "Objectives Progress(Goal Set)",
                  fontSize:25,
                },
                responsive: true,
                legend: {
                  position: "bottom",
                  labels: {
                    fontSize: 14,
                  },
                },
                hover: {
                  mode: "nearest",
                  intersect: true
                },
                animation: {
                  duration: 3000,
                  easing: "easeInOutQuad"
                }
              }
            });

          //showing the progresses 
        const percentage = <?php if ($progress) {
          echo number_format(($progress->quiz_progress + $progress->video_progress + $progress->info_seeking_progress + $progress->notes_progress)/4, 2)??0;
        }?>;

        var comment;
        if (percentage >= 90) {
          comment = `Your rate of progress is excellent! You have total progress of ${percentage}%. This shows your exceptional engagement and proactive attitude towards exploring beyond the provided material.`;
        } else if (percentage >= 70) {
          comment = `Your rate of progress is good! You have total progress of ${percentage}%. This demonstrates your commitment to enhancing your learning experience.`;
        } else if (percentage >= 50) {
          comment = `Your rate of progress is satisfactory. You have total progress of ${percentage}%. This indicates your willingness to broaden your knowledge.`;
        } else {
          comment = `Your rate of progress is below expectations. You have total progress of ${percentage}%. We encourage you to take advantage of the available resources and engage in more independent research to enhance your learning experience.`;
        }
        const commentElement = document.getElementById('externalLinkComment');
        commentElement.textContent = comment;
        commentElement.classList.add('comment-style');

        const xValues = ["Quiz", "Video", "Information_Seeking", "Notes"];
        const yValues = [{{$progress->quiz_progress ?? 0}}, {{$progress->video_progress ?? 0}}, {{$progress->info_seeking_progress ?? 0}}, {{$progress->notes_progress ?? 0}}];
        const barColors = ["blue", "green","orange","red"];

        const progressAnalysis = new Chart("progressAnalysis", {
          type: "bar",
          data: {
            labels: xValues,
            datasets: [{
              label: 'Progres',
              backgroundColor: barColors,
              data: yValues,
            }]
          },
          options: {
            title: {
              display: true,
              text: "Self Progress",
              fontSize:25,
            },
            scales: {
              y: {
                beginAtZero: true
              }
            },
            responsive: true,
            legend: {
              position: "bottom",
              labels: {
                fontSize: 14,
              },
            },
            hover: {
              mode: "nearest",
              intersect: true
            },
            animation: {
              duration: 3000,
              easing: "easeInOutQuad"
            }
          }
        });
      </script>
</x-app-layout>

