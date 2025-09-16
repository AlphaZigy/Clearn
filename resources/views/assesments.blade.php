<x-lecturer-layout>
<!-- Body -->
  <div class='float-right pt-16 px-8 mt-8' style="width: 98%">
    <!-- welcome card -->
    <div class="bg-indigo-700 rounded-lg shadow-md w-full flex-1 px-8 pt-12 pb-16">
      <div class=''>
        <p class="font-medium text-2xl text-gray-300"> Assesments </p>
        <p class="text-gray-300 py-8">
         Leverage interactive exercises and progress analysis to deliver focused support for each student's learning journey.
        </p>

      </div>
      <div class='Progres'>
        <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">{{178}} assesments completed</span>
        <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">{{5}} assesments pending</span>
        <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2"> {{183}} Students Enrolled </span>
      </div>
    </div>
      <div class="w-full pt-16" style="justify-content: space-between; display: flex; flex-direction: row;">
        <div style="width: 50%" class="pr-4">
          <canvas id="line" style="width: 80%; height:300px;"></canvas>
          <div style="width: 80%" class="pl-4">
            <h2 class="font-bold text-black-700 text-lg uppercase underline">Analytics</h2>
            <ul id="preferedTimeAnalytics"></ul>
          </div>
        </div>

        <div style="width: 50%" class="pl-4">
          <canvas id="activity-graph" style="width: 80%; height:300px;"></canvas>
           <div style="width: 80%" class="pl-4">
            <h2 class="font-bold text-black-700 text-lg uppercase underline">Analytics</h2>
            <ul id="activity-comments"></ul>
          </div>
        </div>
      </div>

        <div class="w-full pt-16" style="justify-content: space-between; display: flex; flex-direction: row; flex-wrap:nowrap">
          <div style="width: 50%" class="pr-4">
            <canvas id="progress" style="width: 80%; height:300px;"></canvas>
             <div style="width: 80%" class="pl-4">
            <h2 class="font-bold text-black-700 text-lg uppercase underline">Analytics</h2>
            <ul id="progressAnalytics"></ul>
          </div>
          </div>
        
            <div style="width: 50%" class="pl-4 pb-6">
              <canvas id="topicProgresChart" style="width: 80%; height:300px;"></canvas>
               <div style="width: 80%" class="pl-4">
                <h2 class="font-bold text-black-700 text-lg uppercase underline">Analytics</h2>
                <ul id="topicAnalytics"></ul>
          </div>
            </div>
        </div>
      </div>
  </div>
  <style>
    path {
      stroke: steelblue;
      stroke-width: 2;
      fill: none;
    }
  </style>

  
  <script src="{{asset('/js/d3.min.js')}}"></script>
  <script>

    function countStudents(preferredTimes, timeRanges, gender) {
      preferredTimes.forEach((time) => {
        const hour = time.split(":")[0];
        const range = timeRanges.find((preferredTime) => {
          const [start, end] = preferredTime.preferredTime.split("-");
          return hour >= start && hour < end;
        });
        if (range) {
          if (gender === 'male') {
            range.male++;
          } else if (gender === 'female') {
            range.female++;
          }
        }
      });
      return timeRanges;
    }

    function addHours(time, hours) {
      const [hour, minute] = time.split(":");
      const newHour = parseInt(hour) + hours;
      return `${newHour.toString().padStart(2, "0")}:${minute}`;
    }

    function getPeriod(time) {
      const hour = parseInt(time.substring(0, 2));
      if (hour < 12 && hour){
      return "the morning";
      } else if (hour >= 12 && hour){
      return "the afternoon";
      } else {
      return "the evening";
      }
    }



    $.ajax({
      url: "{{route('analytics')}}",
      method: 'POST',
      data: {
        _token: '{{ csrf_token() }}'
      },
      success: function(response) { 
        const data = JSON.parse(response);

        const malePreferredTimes = data.malePreferredTimes;
        const femalePreferredTimes = data.femalePreferredTimes;
        const maleLogins = data.maleLogins;
        const femaleLogins = data.femaleLogins;
        const topicProgres = data.topicProgress.original;

        const timeRanges = [];
        const startTime = "00:00";
        const endTime = "23:00";
        const interval = 3;

        for (let time = startTime; time <= endTime; time = addHours(time, interval)) {
          const preferredTime = `${time}-${addHours(time, interval)}`;
          timeRanges.push({ preferredTime, male: 0, female: 0 });
        }

        //Counting number of male and female students studying on particular time range
        countStudents(malePreferredTimes, timeRanges, 'male');
        countStudents(femalePreferredTimes, timeRanges, 'female');

        //Preferred Times for Learning Chart
        const ctx = document.getElementById('line').getContext('2d');
        const Linechart = new Chart(ctx, {
          type: 'line',
          data: {
            labels: timeRanges.map(item => item.preferredTime),
            datasets: [
              {
                label: 'Male',
                data: timeRanges.map(item => item.male),
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1,
                fill: 'origin',
              },
              {
                label: 'Female',
                data: timeRanges.map(item => item.female),
                backgroundColor: 'rgba(153, 102, 255, 0.2)',
                borderColor: 'rgba(153, 102, 255, 1)',
                borderWidth: 1,
                fill: '-1'
              }
            ]
          },
          options: {
            title: {
              display: true,
              text: 'Preferred Times for Learning',
              fontSize:25,
            },
            responsive: true,
          }
        });

        const analysisText = [];
        const maxMalePercentage = Math.max(...Linechart.data.datasets[0].data);
        const maxMaleIndex = Linechart.data.datasets[0].data.indexOf(maxMalePercentage);
        const maleTimeRange = Linechart.data.labels[maxMaleIndex];
        const maxFemalePercentage = Math.max(...Linechart.data.datasets[1].data);
        const maxFemaleIndex = Linechart.data.datasets[1].data.indexOf(maxFemalePercentage);
        const femaleTimeRange = Linechart.data.labels[maxFemaleIndex];
        const malePercentage = (maxMalePercentage / Linechart.data.datasets[0].data.reduce((a, b) => a + b, 0)) * 100;
        const femalePercentage = (maxFemalePercentage / Linechart.data.datasets[1].data.reduce((a, b) => a + b, 0)) * 100;
        analysisText.push(`The chart shows the preferred times for learning among male and female students.`);
        analysisText.push(`The majority of male students (<b>${malePercentage.toFixed(2)}</b>%) prefer learning between <b>${maleTimeRange}</b>.`);
        analysisText.push(`Female students, on the other hand, have a more distributed preference, with <b>${femalePercentage.toFixed(2)}</b>% preferring <b>${femaleTimeRange}</b>.`);

        console.log(femaleTimeRange);
       if (getPeriod(maleTimeRange) === getPeriod(femaleTimeRange)) {
        if (getPeriod(femaleTimeRange)=='the morning') {
          analysisText.push(`Both male and female students tend to prefer learning in <b style="color: ${getPeriod(maleTimeRange)}>50? red : gren">${getPeriod(maleTimeRange)}</b>.`);
        } else if (getPeriod(femaleTimeRange)=='the afternoon') {
          analysisText.push(`Both male and female students tend to prefer learning in <b style="color: ${getPeriod(maleTimeRange)>50? 'red' : 'green'}">${getPeriod(maleTimeRange)}</b>.`);
        } else {
          analysisText.push(`Both male and female students tend to prefer learning in <b>${getPeriod(maleTimeRange)}</b>.`);
        }
        } else {
          analysisText.push(`Male students tend to prefer learning in <b>${getPeriod(maleTimeRange)}</b>, while female students prefer <b>${getPeriod(femaleTimeRange)}.`);
        } 
        // Output the analysis text
        document.getElementById('preferedTimeAnalytics').innerHTML = analysisText.join('<br>');


        //Progress analysis by gender to show prefered learning strategies
        const progres = [
          { info: "Video", male: data.maleVideoProgress, female: data.femaleVideoProgress },
          { info: "Information Seeking", male: data.maleInfoSeekingProgress, female: data.femaleInfoSeekingProgress },
          { info: "Quiz", male: data.maleQuizProgress, female: data.femaleQuizProgress },
          { info: "Notes", male: data.maleNotesProgrss, female: data.femaleNotesProgrss },
        ];

        const progressdata = {
          labels: progres.map((entry) => entry.info),
          datasets: [{
            label: 'Male',
            backgroundColor: 'rgba(75, 192, 192, 1)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 1,
            data: progres.map((entry) => entry.male),
          }, {
            label: 'Female',
            backgroundColor: 'rgba(153, 102, 255, 1)',
            borderColor: 'rgba(153, 102, 255, 1)',
            borderWidth: 1,
            data: progres.map((entry) => entry.female),
          }]
        };

        const chartElement = document.getElementById('progress').getContext('2d');
        const chart = new Chart(chartElement, {
          type: 'bar',
          data: progressdata,
          backgroundColor: ['red', "blue"],
          options: {
            title: {
              display: true,
              text: "Progress analysis by gender",
              fontSize:25,
            },
            responsive: true,
            scales: {
              y: {
                beginAtZero: true
              }
            }
          }
        });

        const analysisText1 = [];

        // Calculate the total progress for male and female students
        const maleTotal = progressdata.datasets[0].data.reduce((a, b) => a + b, 0);
        const femaleTotal = progressdata.datasets[1].data.reduce((a, b) => a + b, 0);

        // Find the highest progress for male and female students
        const maxMaleProgress = Math.max(...progressdata.datasets[0].data);
        const percentageMaxmaleProgress = (maxMaleProgress/183)*100;
        const maxFemaleProgress = Math.max(...progressdata.datasets[1].data);
        const percentageMaxfemaleProgress = (maxFemaleProgress/183)*100;
        // Determine the learning activity with the highest progress for each gender
        const maleActivityIndex = progressdata.datasets[0].data.indexOf(maxMaleProgress);
        const femaleActivityIndex = progressdata.datasets[1].data.indexOf(maxFemaleProgress);

        // Generate the analysis text
        analysisText1.push(`The chart shows the progress of male and female students in various learning activities.`);
        analysisText1.push(`Male students have made significant progress in <b>${progressdata.labels[maleActivityIndex]} (${percentageMaxmaleProgress.toFixed(2)}</b>%).`);
        analysisText1.push(`Female students have made progress in <b>${progressdata.labels[femaleActivityIndex]} (${percentageMaxfemaleProgress.toFixed(2)}</b>%).`);
        if (maleActivityIndex === femaleActivityIndex) {
          analysisText1.push(`Both male and female students tend to excel in <b>${progressdata.labels[maleActivityIndex]}</b>.`);
          } else {
          analysisText1.push(`The data suggests that male students tend to excel in <b>${progressdata.labels[maleActivityIndex]}</b>, while female students prefer <b>${progressdata.labels[femaleActivityIndex]}</b>.`);
        }
        document.getElementById('progressAnalytics').innerHTML = analysisText1.join('<br>');


        //Topic complexity analysis  
        const topicChart = document.getElementById('topicProgresChart').getContext('2d');
        const topicData = {
          labels: topicProgres.map(topic => topic.topic),
          datasets: [{
            label: 'Number Passed',
            data: topicProgres.map(topic => topic.numberPassed),
            backgroundColor: ['#f00','#0f0','#00f','#ff0','#f0f','#0ff','#fe0','#eaf','#5ff','#f5f'],
            borderColor: ['#fa500000','#afe00000','#fea00000','#eaf00000','#efa00000','#fea00000'],
            borderWidth: 2
          }]
        };
        new Chart(topicChart, {
            type: 'bar',
            data: topicData,
            options: {
              title: {
                  display: true,
                  text: "Topic Complexity Analysis",
                  fontSize:25,
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                responsive: true,
            }
        });

        const analysisText2 = [];

        //calculating the most complex topic
        const maxComplexity = Math.max(...topicData.datasets[0].data);
        const percentageMaxcomplexity = (maxComplexity/183)*100;
        const mostComplexTopic = topicData.labels[topicData.datasets[0].data.indexOf(maxComplexity)];

        //Calculating the least complex topic
        const minComplexity = Math.min(...topicData.datasets[0].data);
        const percentageMincomplexity = (minComplexity/180)*100;
        const leastComplexTopic = topicData.labels[topicData.datasets[0].data.indexOf(minComplexity)];

        // Generating the analysis text
        analysisText2.push(`The chart shows the complexity level of various topics in C programming course.`);
        analysisText2.push(`The most complex topic is <b>${leastComplexTopic} (${percentageMincomplexity}%)</b>, which may require additional support or practice.`);
        analysisText2.push(`The least complex topic is <b>${mostComplexTopic} (${percentageMaxcomplexity}%),</b>, which may be a good starting point for students.`);
        analysisText2.push(`The data suggests that students may need more practice and review for complex topics like <b>${leastComplexTopic}</b>.`);
        analysisText2.push(`Instructors can consider offering additional resources or support for more complex topics.`);

        // Output the analysis text
        document.getElementById('topicAnalytics').innerHTML = analysisText2.join('<br>');
      },
      error: function(err) {
        console.log(err);
      }
    });

    //Prefered Strategies chart
    const activityData = {
      goal_setting: 183,
      planning: 180,
      info_seeking: 16,
      self_evaluation: 66,
      self_motivation: 50
    };

	const ctx = document.getElementById('activity-graph').getContext('2d');
	const activityGraph = new Chart(ctx, {
		type: 'bar',
		data: {
			labels: Object.keys(activityData),
			datasets: [{
				label: 'Number of Students',
				data: Object.values(activityData),
				backgroundColor: ['#4e9', "#67d", "#9dd", "#4ed", "#7ed"],
				borderColor: ['#4d5', "#7d5", "#9d5", "#4e5", "#7e5"],
				borderWidth: 1
			}]
		},
		options: {
			title: {
				display: true,
				text: "SRL Strategy Analysis",
				fontSize: 25
			},
			scales: {
				y: {
					beginAtZero: true
				}
			},
			legend: {
				display: false
			}
		}
	}); 

    const maxProgress = Math.max(...Object.values(activityData));
    const mostProgressActivity = Object.keys(activityData).find(key => activityData[key] === maxProgress);
    const minProgress = Math.min(...Object.values(activityData));
    const leastProgressActivity = Object.keys(activityData).find(key => activityData[key] === minProgress);

    const comments = [];
    comments.push(`Students have made the most progress in ${mostProgressActivity} with ${maxProgress} activities completed.`);
    comments.push(`Students need to focus on ${leastProgressActivity} with only ${minProgress} activities completed.`);

    // Output the comments
    document.getElementById('activity-comments').innerHTML = comments.join('<br>');


  //   const progres1 = [
  //     { info: "Viewing Video", male: 100, female: 45 },
  //     { info: "External Information", male: 25, female: 10 },
  //     { info: "Taking Quizes", male: 69, female: 60 },
  //     { info: "Reading", male: 30, female: 29 },
  //   ];

  //     const pieData = {
  //         labels: progres1.map((entry) => entry.info),
  //         datasets: [{
  //           label: 'Male',
  //           backgroundColor: '#4ed',
  //           borderColor: '#4d5',
  //           borderWidth: 1,
  //           data: progres1.map((entry) => entry.male),
  //         }, {
  //           label: 'Female',
  //           backgroundColor: '#9dd',
  //           borderColor: '#7ed',
  //           borderWidth: 1,
  //           data: progres1.map((entry) => entry.female),
  //         }]
  //       };

  //  const chartElement = document.getElementById('pie').getContext('2d');
  //       const chart = new Chart(chartElement, {
  //         type: 'bar',
  //         data: pieData,
  //         backgroundColor: ['#4e9', "#67d"],
  //         options: {
  //           title: {
  //             display: true,
  //             text: "Progress analysis by gender",
  //             fontSize:25,
  //           },
  //           responsive: true,
  //           scales: {
  //             y: {
  //               beginAtZero: true
  //             }
  //           }
  //         }
  //       });

        
  </script>
</x-lecturer-layout>