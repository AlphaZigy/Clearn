<x-lecturer-layout>
        @php
           $tutorial_key = 1;
           $green = '#0f0';
           $white = '#fff';
           $done = '/images/tick-cta-green.svg';
           $add = '/images/Add btn (1).png'
        @endphp 

     <div class="float-right py-16 px-8 mt-8" style="width: 98%">
        <div class="bg-green-700 rounded-lg shadow-md w-full flex-1 px-8 pt-0 pb-8">
            <h1 class="font-medium text-6xl text-gray-300 py-8" >Upload Tutorial Notes</h1>
        </div>

       <div class="grid mt-8" style="grid-template-columns:repeat(5,minmax(0,1fr));">
          @foreach($tutorials as $tutorial)
            <form action="{{route('notes.upload')}}" method="POST" style="
            box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2); 
            transition: 0.3s; 
            width: 85%; 
            border-radius: 0.5em; 
            padding: 20px; 
            background: #d4d4d4; 
            margin-bottom:2em" >
            @csrf
                <button type="submit" name="topic" value="{{$tutorial->tutorial_key}}" class="justify-center shadow-outline:hover">
                    <div style="padding: 2px 16px;" class="justify-center">
                        <p>{{$tutorial->tutorial_definition}}</p>
                        <img src="/images/blue-document-pdf.png" alt="doc">
                    </div>
                </button>
                <input type="hidden" name="name" value="{{$tutorial->tutorial_definition}}">
                <input type="hidden" name="key" value="{{$tutorial->tutorial_key }}">
            </form>
            @php
            $tutorial_key++;
            @endphp 
        @endforeach
       </div>
    </div> 
    
</x-lecturer-layout>
