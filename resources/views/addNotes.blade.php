<x-lecturer-layout>
    <div class="float-right py-16 px-8 mt-8" style="width: 98%">
        <div class="bg-green-700 rounded-lg shadow-md w-full flex-1 px-8 pt-0 pb-8">
            <h1 class="font-medium text-6xl text-gray-300 py-8" >{{$tutorial->name}}</h1>
        </div>
       <div class="mt-8 px-4">
         <form action="{{route('notes.save')}}" method="POST">
            @csrf
            <textarea id="notes" name="notes" rows="30"></textarea>
            <input type="hidden" name="tutorial_key" value="{{$tutorial->key}}">
             <div>
                <input type="submit" value="Save Notes" class="bg-blue-700 rounded px-3 py-1 text-sm font-bold text-teal-800 mr-2 mb-2 text-white">
             </div>
        </form>
       </div>
    </div> 
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            CKEDITOR.replace('notes');
                
            CKEDITOR.instances.notes.on('save', function(event) {
                saveNotes();
            });
        });

        function saveNotes() {
            var notes = CKEDITOR.instances.notes.getData();

            $.ajax({
                url: "{{ route('notes.save') }}",
                type: 'POST',
                data: {
                    notes: notes,
                    tutorial_key: '{{$tutorial->key}}',
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if(success){
                       alert('Success')
                    }
                }
            });
        }
    </script>
</x-lecturer-layout>
