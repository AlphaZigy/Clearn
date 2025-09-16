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
                    <a href="{{route('messages.create')}}" class="inline-block bg-gray-200 rounded-full px-3 py-2 text-sm font-semibold text-teal-800 mr-2 mb-2"> New Message </a>
                </div>
            </div>
            <div class="ml-16">
                <h1>Create a new message</h1>
                <form action="{{ route('messages.store') }}" method="post">
                    {{ csrf_field() }}
                    <div class="col-md-6">
                        <!-- Subject Form Input -->
                        <div class="form-group">
                            <input type="text" class="form-control" name="subject" placeholder="Subject"
                            value="{{ old('subject') }}">
                        </div>

                        <!-- Message Form Input -->
                        <div class="form-group">
                            <textarea name="message" rows="10" class="form-control" placeholder="Type your message here">{{ old('message') }}</textarea>
                        </div>

                        @if($users->count() > 0)
                            <div class="checkbox">
                                @foreach($users->where('role', 'student') as $user)
                                    <label title="{{ $user->name }}"><input type="checkbox" name="recipients[]"
                                        value="{{ $user->id }}">{!!$user->name!!}</label>
                                @endforeach
                            </div>
                        @endif
                
                        <!-- Submit Form Input -->
                        <div class="form-group">
                            <x-primary-button class="btn btn-primary">
                                {{ __('Send Message') }}
                            </x-primary-button>

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </x-lecturer-layout>
@else
    <x-app-layout>
      <div class='float-right py-2 px-8 mt-8' style="width: 98%; margin-top: 5em">
            <!-- welcome card -->
            <div class="bg-green-700 rounded-lg shadow-md w-full flex-1 px-8 pt-0 pb-4">
                <div class=''>
                    <h1 class="font-medium text-6xl text-gray-300 py-8" > Messages </h1>
                </div>
                <div class='Progres'>
                    <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2"> Unread Massages</span>
                    <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-teal-800 mr-2 mb-2"> 3 Participants</span>
                    <a href="{{route('messages.create')}}" class="inline-block bg-gray-200 rounded-full px-3 text-sm font-semibold text-teal-800 mr-2 mb-2"> New Message </a>
                </div>
            </div>
            <div class="ml-16">
                <h1>Create a new message</h1>
                <form action="{{ route('messages.store') }}" method="post">
                    {{ csrf_field() }}
                    <div class="col-md-6">
                        <!-- Subject Form Input -->
                        <div class="form-group">
                            <x-text-input type="text" class="form-control" name="subject" placeholder="Subject" value="{{ old('subject') }}"/>
                        </div>

                        <!-- Message Form Input -->
                        <div class="form-group">
                            <label class="control-label">Message</label>
                            <textarea name="message" rows="10" class="form-control" placeholder="Type your message here">{{ old('message') }}</textarea>
                        </div>

                        @if($users->count() > 0)
                            <div class="checkbox">
                                @foreach($users as $user)
                                    <label title="{{ $user->name }}"><input type="checkbox" name="recipients[]"
                                        value="{{ $user->id }}">{!!$user->name!!}
                                    </label>
                                @endforeach
                            </div>
                        @endif
                
                        <!-- Submit Form Input -->
                        <div class="form-group">
                             <x-primary-button class="btn btn-primary">
                                {{ __('Send Message') }}
                            </x-primary-button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </x-app-layout>
@endif
