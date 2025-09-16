<x-lecturer-layout>
    <div class=' float-right py-16 px-8 mt-8' style="background: transparent; width: 98%">

    <div class="content w-full">
            <div class="topbar w-full">
                <div class="welcome">Dashboard</div>
            </div>

            <div class="banner" style="justify-content: space-around">
                <img src="/images/clearn.png" alt="clearn">
            </div>

            <div class="tabs">
                <a href="#" class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">{{$usersCount}} Students</a>
                <a href="{{route('managetutorials')}}" class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">{{$uploadedTutorials}} Topics Uploaded</a>
                <a href="#" class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">{{'1'}} Courses</a>
                <a href="{{route('messages')}}" class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">{{$unreadMessages}} Massages</a>
                <a href="#" class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2">{{'0'}} Students Need Help</a>
            </div> 
            
            <div class="students">
              @foreach ($users as $user)
            <form action="{{ route('student') }}" method="post">
              @csrf
                <div class="student rounded-lg shadow-md hover:bg-gray-200 py-4">
                  <p class="flex justify-around"><span class="font-medium text-2xl text-teal-900 pb-4">{{ $user->name }}</span><span class="text-gray-700 text-lg pl-9">{{$user->registration_number}}</span></p>
                    <input type="hidden" name="name" value="{{$user->name}}">
                    <input type="hidden" name="id" value="{{$user->id}}">
                    <input type="hidden" name="created_at" value="{{$user->created_at}}">
                    <input type="hidden" name="reg" value="{{$user->registration_number}}">
                    <input name = "startTutorial" class='inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2 float-right' type='submit' value='View More'>
                </div>
              </form>
              @endforeach
              </div>
        </div>
  </div>
  <script>
    const xValues = ["Quiz", "Panctuality", "Information_Seeking", "Interaction"];
    const yValues = [88, 30, 44, 24];
    const barColors = ["green", "red","yellow","red"];

    const barChart = new Chart("barChart", {
      type: "bar",
      data: {
        labels: xValues,
        datasets: [{
          backgroundColor: barColors,
          data: yValues
        }]
      },
       options: {
            title: {
              display: true,
              text: "All Students Progress"
            },
            responsive: true,
            maintainAspectRatio: false,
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
</x-lecturer-layout>
