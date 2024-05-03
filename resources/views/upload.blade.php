<x-lecturer-layout>
    <div class="w-5/6 float-right py-16 px-8 mt-8">
    <h1>Upload Tutorial</h1>
    <form action="/saveUpload" method="POST" enctype="multipart/form-data" class="bg-white rounded-md  overflow-hidden shadow px-4 py-6 mb-8 border border-gray-400">
        @csrf
         <div class="w-full flex-1 px-8 pt-12 pb-16">
            <x-input-label for="title" :value="__('Tutorial key')" />
            <x-text-input id="title" class="block mt-1 w-full" type="text" name="tutorial_key" value="Tutorial 1" required/>
        </div>

        <div class="w-full flex-1 px-8 pt-12 pb-16">
            <x-input-label for="title" :value="__('Title')" />
            <x-text-input id="title" class="block mt-1 w-full" type="text" placeholder="Enter tutorial title" name="tutorial_definition" :value="old('name')" required/>
        </div>
        <div class="w-full flex-1 px-8 pt-12 pb-16">
            <x-input-label for="title" :value="__('Discription')" />
            <textarea class="form-control w-full rounded-lg" id="description" name="tutorial_definition" rows="3" placeholder="Enter tutorial description" required></textarea>
        </div>
        <div class="w-full flex-1 px-8 pt-12 pb-16">
            <x-input-label for="title" :value="__('File')" />
            <input type="file" class="form-control-file w-full rounded-lg" id="file" name="tutorial_definition" accept="video/*" required>
        </div>
        <button type="submit" 
        class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
            Upload
        </button>
    </form>
</div>
</x-lecturer-layout>