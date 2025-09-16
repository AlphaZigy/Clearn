<div id="quiz" class="float-right py-16 px-8 mt-8" style="width: 98%">
    <h1>Please set quiz questions for {{$key}}</h1>
    <form wire:submit.prevent="saveQuiz" class="bg-white rounded-md overflow-hidden shadow px-4 py-6 mb-8 border border-gray-400">
        @csrf
        <x-text-input id="title" class="hidden" type="text" name="tutorial_key" wire:model="tutorialKey" value="{{$key}}" required />
        @foreach ($questions as $index => $question)
            <div wire:key="question-{{ $index }}" class="w-full flex-1 px-8">
                <x-input-label for="title" :value="__('Question')" />
                <x-text-input id="question{{ $index }}" class="block mt-1 w-full" type="text" placeholder="Enter question here" name="questions.{{ $index }}.question_text" wire:model="questions.{{ $index }}.question_text" required />
                @error('questions.'.$index.'.question_text') <span class="text-red-500">{{ $message }}</span> @enderror
                <x-input-label for="title" :value="__('First Answer')" />
                <x-text-input id="first_answer{{ $index }}" class="block mt-1 w-full" type="text" placeholder="Enter first answer here" name="questions.{{ $index }}.first_answer" wire:model="questions.{{ $index }}.first_answer" required />
                @error('questions.'.$index.'.first_answer') <span class="text-red-500">{{ $message }}</span> @enderror
                <x-input-label for="title" :value="__('Second Answer')" />
                <x-text-input id="second_answer{{ $index }}" class="block mt-1 w-full" type="text" placeholder="Enter second answer here" name="questions.{{ $index }}.second_answer" wire:model="questions.{{ $index }}.second_answer" required />
                @error('questions.'.$index.'.second_answer') <span class="text-red-500">{{ $message }}</span> @enderror
                <x-input-label for="title" :value="__('Third Answer')" />
                <x-text-input id="third_answer{{ $index }}" class="block mt-1 w-full" type="text" placeholder="Enter third answer here" name="questions.{{ $index }}.third_answer" wire:model="questions.{{ $index }}.third_answer" required />
                @error('questions.'.$index.'.third_answer') <span class="text-red-500">{{ $message }}</span> @enderror
                <x-input-label for="title" :value="__('Fourth Answer')" />
                <x-text-input id="fourth_answer{{ $index }}" class="block mt-1 w-full" type="text" placeholder="Enter fourth answer here" name="questions.{{ $index }}.fourth_answer" wire:model="questions.{{ $index }}.fourth_answer" required />
                @error('questions.'.$index.'.fourth_answer') <span class="text-red-500">{{ $message }}</span> @enderror
                <x-input-label for="title" :value="__('Correct Answer')" />
                <x-text-input id="correct_answer{{ $index }}" class="block mt-1 w-full" type="text" placeholder="Enter correct answer here" name="questions.{{ $index }}.correct_answer" wire:model="questions.{{ $index }}.correct_answer" required />
                @error('questions.'.$index.'.correct_answer') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>
        @endforeach
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150"> Save </button>
    </form>
    <br><br>
    <button id="add" class="float-right btn btn btn-outline-dark" wire:click="addQuestion"> 
        <svg class="w-6 h-6 mr-2" fill="black" stroke="currentColor" viewBox="0 0 24 24" xmlns="(link unavailable)"> 
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"> 
            </path> 
        </svg> 
        Add Question 
    </button>
</div>