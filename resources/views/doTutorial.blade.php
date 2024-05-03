<x-app-layout>
<!-- Body -->
  <div class='w-5/6 float-right py-16 px-8'>
    
    <div class='pb-4'>
      <p class="font-medium text-2xl text-gray-900">{{ $tutorials->definition }}</p>
    </div>
    <!-- welcome card -->
    <div class="bg-gray-300 rounded-lg shadow-md w-full">
      <video id="myVideo" controls class="w-full px-24">
        <source src="" type="video/mp4">
      </video>
    </div>
 
    <div class="bg-white rounded-lg w-full pt-4 ">
      <div class='Progres'>

        <a href="" download><span class="inline-block bg-blue-700 rounded-full px-8 py-1 text-sm font-semibold text-white mr-2 mb-2"> Download tutorial pdf</span></a>
        <a href='' download><span class="inline-block bg-green-700 rounded-full px-8 py-1 text-sm font-semibold text-white mr-2 mb-2"> Download tutorial video</span></a>
    
        <a href="" download><span class="inline-block bg-blue-700 rounded-full px-8 py-1 text-sm font-semibold text-white mr-2 mb-2"> Download tutorial pdf</span></a>
        <a href='' download><span class="inline-block bg-green-700 rounded-full px-8 py-1 text-sm font-semibold text-white mr-2 mb-2"> Download tutorial video</span></a>
    
       <form method = "POST" action="{{ route('quiz') }}" class="bg-white" style="display: inline">
        @csrf
       <button type= "submit" name ="t_key" value="{{$tutorials['tutorial_key']}}"><span class="inline-block bg-gray-700 rounded-full px-8 py-1 text-sm font-semibold text-white mr-2 mb-2"> Take a quiz test </span></button>
       </form> 
      </div>
    </div>
  </div>
 </x-app-layout> 