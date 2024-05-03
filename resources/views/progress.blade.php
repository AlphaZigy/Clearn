<x-app-layout>
      <div class='w-5/6 float-right py-16 px-8 mt-8'>

    <!-- welcome card -->
    <div class='bg-orange-500 rounded-md shadow-md w-full pt-12 pb-0'>
      <div class='px-8'>
        <p class='font-medium text-2xl text-gray-200'>My progress</p>
        <p class='text-gray-200 py-8'> Don’t compare your progress to that of others. We need our own time to travel our own distance. Work hard for you and your own goals. 
          Make measurable progress in reasonable time and earn badges.</p>
        <div class='Progress pb-4'>
          <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2"> ...course completed</span>
          <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">....Courses in progress</span>
          <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">......Badge</span>
        </div>
      </div>
      <a href="TutorialsPage.php">
        <div class=' flex bg-green-500 h-16 rounded-b-md items-center'>
          <p class='flex-1 w-full text-center text-2xl font-medium text-gray-900'> Keep making progress</p>
        </div>
      </a>
    </div>
    <form action="Tutorial.php" method="POST">
    <div class='mt-8 w-full'>
   
      <p class='text-md font-semibold pb-2'> ....... <mark className='text-sm font-medium'>  ....%</mark></p>
      <input name="" value="" type="text" style="display:none;">
      <input name=" value="" type="text" style="display:none;">
      <div class='bg-gray-400 w-full h-4 rounded-full'>
        <div class='rounded-full h-full'>  
        </div>
      </div>
      <div class='relative mt-4 cursor-pointer w-full pb-4 h-10'>
      <input name = "" class='absolute cursor-pointer inset-y-0 right-0 px-12 py-2 bg-blue-600 rounded-full text-gray-300 text-lg' type='submit' value='Continue'>
    </div>
    </div>

    
</form>
<div class="container">
<h3 class="mt-3 mb-0">Self Evaluation</h3>  
<div class="row">
    <div class="col-lg-7 pt-6">
      <div>
        <h3>Time Spent Analysis against Goal Set</h3>
        <canvas id="progressChart" style="max-width: 600px; max-height:600px;"></canvas>
      </div>
    </div>
    <div class="col-lg-5 pt-6">
      <div id="analysis">
        <h3>Analysis</h3>
        <p ><span class="statstitle">Total Time Spent:</span> <span id="totalTimeSpent"></span></p>
        <p ><span class="statstitle">Expected Total Time:</span> <span id="expectedTotalTime"></span></p>
        <p ><span class="statstitle">Deviation from Goal:</span></p>
        <ul id="deviationList"></ul>
      </div>
    </div>
  </div>
</div>

<div class="container">
<h3 class="mt-3 mb-0">Self Monitoring / Discipline</h3>  
<div class="row">
    <div class="col-lg-6 pt-6">
      <div>
        <h3>Analysis</h3>
        <p><span class="positive" id="punctualityAnalysis" style="font-size: 16px; font-weight: bold; text-decoration: underline;"></span></p>
      </div>
    </div>
    <div class="col-lg-6 pt-6">
      <div id="analysis">
        <h3>Punctuality Graph</h3>
        <canvas id="punctualityChart" style="max-width: 600px; max-height:600px;"></canvas>
      </div>
    </div>
  </div>
</div>
<div class="container">
<h3 class="mt-3 mb-0">Information Seeking</h3>
<div class="row">
    <div class="col-lg-6 pt-6">
      <div>
        <h3>Additional Information Accessed</h3>
        <canvas id="pieChart" style="max-width: 300px; max-height:300px;"></canvas>
      </div>
    </div>
    <div class="col-lg-6 pt-6">
      <div id="analysis">
        <h3>Analysis</h3>
       <p><span id="externalLinkComment"></span></p> 
      </div>
    </div>
  </div>
</div>

<div class='pt-12'>
      <p class='text-xl font-semibold text-gray-800'>Badges</p>
    </div>
<div style="float:left; margin-left:2%; margin-top:3%;">
    <div class="bg-white max-w-sm rounded-md hover:bg-gray-200 overflow-hidden shadow border border-gray-400 mb-8 mt-4 w-48 transition duration-500 ease-in-out transform hover:-translate-y-2 hover:scale-105">
      <p class="font-bold text-md text-green-800 pb-4 px-2 py-4">.......</p>
      <div class="w-full h-48 mr-4 bg-contain" style="background-image: url(completion2.jpg);"></div>
      <p class='text-center text-xl font-medium text-white bg-blue-500 my-2 mx-2 rounded'> Share </p>
    </div>
    
</div>
     <p style="position: absolute;" id='h' class='text-sm font-semibold text-teal-800 py-2'> Get more Badges by completing courses and writing quizes</p>

  </div>
</x-app-layout>