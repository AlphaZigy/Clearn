<x-lecturer-layout>
    <div class="float-right py-16 px-8 mt-8" style="width: 98%">
        <div class="bg-green-700 rounded-lg shadow-md w-full flex-1 px-8 pt-0 pb-8">
            <h1 class="font-medium text-6xl text-gray-300 py-8">{{ $submission->student->name }}</h1>
        </div>

    {{-- <p><strong>Student Name:</strong> {{ $submission->student->name }}</p> --}} <br> <br>
    <p><strong>Submitted Code:</strong></p>

    <div class="bg-gray-100 p-4 rounded-lg">
        <pre>{{ $submission->code }}</pre>
    </div>

    <form action="{{ route('lecturer.submissions.update', $submission->id) }}" method="POST">
        @csrf
        @method('PUT')

        <select name="status" class="form-control">
            <option value="pending" {{ $submission->status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="reviewed" {{ $submission->status == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
        </select>

        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-md mt-2">Update Status</button>
    </form>
</x-lecturer-layout>

