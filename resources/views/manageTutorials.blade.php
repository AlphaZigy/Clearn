<x-lecturer-layout>

     <div class="float-right py-16 px-8 mt-8 grid" style="grid-template-columns:repeat(6,minmax(0,1fr)); width: 95%">
        @php
           $tutorial_key = 1;
           $green = '#0f0';
           $white = '#fff';
           $done = '/images/tick-cta-green.svg';
           $add = '/images/Add btn (1).png'
        @endphp 
        @foreach($topics as $topic)
        @php $isAdded = $tutorial_definition->contains($topic); @endphp
        <form action="{{$isAdded ? '#' : route('upload')}}" method="{{$isAdded ? 'GET' : 'POST'}}" style="
        box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2); 
        transition: 0.3s; 
        width: 85%; 
        border-radius: 0.5em; 
        padding: 20px; 
        background: #fff; 
        margin-bottom:2em" >
        @csrf
            <button type="submit" name="topic" value="{{$topic}}" >
                <img src="{{$isAdded ? $done : $add}}" alt="Avatar" style="width:100%">
                <div style="padding: 2px 16px;">
                    <p>{{$topic}}</p>
                </div>
            </button>
             <input class="font-medium text-2xl text-teal-900 pb-4" name="key" value="{{'Tutorial_'.$tutorial_key }}" style="display: none">
        </form>
         @php
           $tutorial_key++;
        @endphp 
        @endforeach
    </div> 
    
</x-lecturer-layout>
