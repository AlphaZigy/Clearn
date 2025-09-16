@if (Auth::user()->role == 'lecturer')
    <x-lecturer-layout>
        <div class='float-right py-2 px-8 mt-8' style="width: 98%; margin-top: 5em">
                <!-- welcome card -->
                <div class="bg-green-700 rounded-lg shadow-md w-full flex-1 px-8 pt-0 pb-4">
                <div class=''>
                    <h1 class="font-medium text-6xl text-gray-300 py-8" > Messages </h1>
                </div>
                <div class='Progres'>
                   <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2 py-2"> Unread Massages</span>
                    <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2 py-2"> Chats</span>
                    <a href="{{route('messages.create')}}" class="inline-block bg-gray-200 rounded-full px-3 py-2 text-sm font-semibold text-teal-800 mr-2 mb-2"> New Message</a>
                </div>
                </div>
                <div class="bg-white rounded-lg shadow-md w-full flex-1 px-8 pt-8 pb-16">
                    <h1>{{ $thread->subject }}</h1>
                    @each('messenger.partials.messages', $thread->messages, 'message')

                    @include('messenger.partials.form-message')
                </div>
        </div>
    </x-lecturer-layout>
@else
    <x-app-layout>
        <div class='float-right py-2 px-8 mt-8' style="width: 98%; margin-top: 5em">
                <!-- welcome card -->
                <div class="bg-green-700 rounded-lg shadow-md w-full flex-1 px-8 pt-4 pb-4">
                    <div class=''>
                       <h1 class="font-medium text-6xl text-gray-300 py-8" > Messages </h1> 
                    </div>
                    <div class='Progres'>
                       <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2 py-2"> Unread Massages</span>
                    <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2 py-2"> Chats</span>
                    <a href="{{route('messages.create')}}" class="inline-block bg-gray-200 rounded-full px-3 py-2 text-sm font-semibold text-teal-800 mr-2 mb-2"> New Message </a>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-md w-full flex-1 px-8 pt-8 pb-16">
                    <h1 class="font-bold text-lg">Subject: {{ $thread->subject }}</h1>
                    @each('messenger.partials.messages', $thread->messages, 'message')

                    @include('messenger.partials.form-message')
                </div>
        </div>
    </x-app-layout>
@endif    
