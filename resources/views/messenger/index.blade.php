@if (Auth::user()->role == 'lecturer')
    <x-lecturer-layout>
          <!-- Body -->
            <div class='float-right py-2 px-8 mt-8' style="width: 98%; margin-top: 5em">
                <!-- welcome card -->
                <div class="bg-green-700 rounded-lg shadow-md w-full flex-1 px-8 pt-0 pb-4">
                <div class=''>
                    <h1 class="font-medium text-6xl text-gray-300 py-8" > Messages </h1>
                </div>
                <div class='Progres'>
                    <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2 py-2">  Unread Massages</span>
                    <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2 py-2"> Chats</span>
                    <a href="{{route('messages.create')}}" class="bg-gray-200 rounded-full px-3 py-2 text-sm font-semibold text-teal-800 mr-2 mb-2"> New Message </a>
                </div>
                </div>
                <!-- Messages list -->
                    @include('messenger.partials.flash')

                    @each('messenger.partials.thread', $threads, 'thread', 'messenger.partials.no-threads')
            </div>
       
    </x-lecturer-layout>
@else
    <x-app-layout>
          <!-- Body -->
            <div class='float-right py-2 px-8 mt-8' style="width: 98%; margin-top: 5em">
                <!-- welcome card -->
                <div class="bg-green-700 rounded-lg shadow-md w-full flex-1 px-8 pt-0 pb-4">
                    <div class=''>
                        <h1 class="font-medium text-6xl text-gray-300 py-8" > Messages </h1>
                    </div>

                    <div class=''>
                        <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2 py-2"> Unread Massages</span>
                        <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2 py-2"> Chats</span>
                        <span class="bg-gray-200 rounded-full px-3 py-2 text-md font-semibold text-teal-800 mr-2 mb-2"> <a href="{{route('messages.create')}}"> <!--<i class="fa fa-add fa-x2"></i>--> New Message</a></span>
                    </div>
                </div>
                <!-- Messages list -->
                    @include('messenger.partials.flash')

                    @each('messenger.partials.thread', $threads, 'thread', 'messenger.partials.no-threads')
            </div>
       
    </x-app-layout>
@endif
